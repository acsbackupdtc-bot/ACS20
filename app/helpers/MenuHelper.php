<?php
/**
 * MenuHelper
 * Classe responsável por processar os dados brutos do banco (es_dict)
 * Parsing hierárquico usando > e -
 */
class MenuHelper
{
    public static function buildMenuArray(array $raw_db_data): array
    {
        $user_level = 10;
        $is_supervisor = true;

        $menu_items = [];

        foreach ($raw_db_data as $item) {
            $name = $item['Nome'] ?? '';
            $text = $item['Texto'] ?? '';

            if (empty($name)) {
                error_log("❌ Erro: item de menu sem 'Nome' em buildMenuArray()");
                continue;
            }

            $menu_item = [
                'type'  => 'dropdown',
                'title' => htmlspecialchars($name),
                'icon'  => 'fa-folder-open-o',
                'items' => []
            ];

            if (empty($text)) {
                // Se não houver texto, adiciona apenas o dropdown vazio
                $menu_items[] = $menu_item;
                continue;
            }

            $text  = str_replace("\r", '', $text);
            $lines = explode("\n", $text);

            $menu_item['items'] = self::parseHierarchicalMenu($lines, $user_level, $is_supervisor);

            if (!empty($menu_item['items'])) {
                $menu_items[] = $menu_item;
            } else {
                error_log("❌ Erro: nenhum item válido encontrado para menu '{$name}'");
            }
        }
        
        return $menu_items;
    }

    /**
     * Processa as linhas hierarquicamente usando > e -
     */
    private static function parseHierarchicalMenu(array $lines, $user_level, $is_supervisor): array
    {
        $items = [];
        $current_header   = null;
        $current_children = [];

        foreach ($lines as $line) {
            $line = trim($line);
            if (empty($line)) continue;

            // Fim de um grupo -
            if ($line === '-') {
                if ($current_header !== null && !empty($current_children)) {
                    $items[] = [
                        'type'  => 'expandable',
                        'title' => $current_header,
                        'items' => $current_children
                    ];
                }
                $current_header   = null;
                $current_children = [];
                continue;
            }

            // Ignora linhas que começam com ;
            if (str_starts_with($line, ';')) continue;

            // Item com > (filho)
            if (str_starts_with($line, '>')) {
                $child_content = trim(substr($line, 1));

                if (strpos($child_content, ';') !== false) {
                    $parts      = explode(';', $child_content, 3);
                    $title      = trim($parts[0]);
                    $route      = trim($parts[1] ?? '');
                    $access_req = $parts[2] ?? null;

                    $allowed = self::checkAccess($user_level, $is_supervisor, $access_req);

                    if ($allowed && !empty($title) && !empty($route)) {
                        $current_children[] = [
                            'type'  => 'link',
                            'route' => htmlspecialchars($route),
                            'title' => htmlspecialchars($title)
                        ];
                    } else {
                        error_log("❌ Erro: acesso negado ou dados inválidos em item filho '{$child_content}'");
                    }
                } else {
                    // HEADER filho tratado como link
                    $current_children[] = [
                        'type'  => 'link', 
                        'route' => strtolower(str_replace(' ', '-', $child_content)),
                        'title' => htmlspecialchars($child_content)
                    ];
                }
                continue;
            }

            // Header principal (sem >)
            if (strpos($line, ';') !== false) {
                $parts      = explode(';', $line, 3);
                $title      = trim($parts[0]);
                $route      = trim($parts[1] ?? '');
                $access_req = $parts[2] ?? null;

                $allowed = self::checkAccess($user_level, $is_supervisor, $access_req);

                if ($allowed && !empty($title) && !empty($route)) {
                    $items[] = [
                        'type'  => 'link',
                        'route' => htmlspecialchars($route),
                        'title' => htmlspecialchars($title)
                    ];
                } else {
                    error_log("❌ Erro: acesso negado ou dados inválidos em item principal '{$line}'");
                }
            } else {
                // HEADER principal
                if ($current_header !== null && !empty($current_children)) {
                    $items[] = [
                        'type'  => 'expandable',
                        'title' => $current_header,
                        'items' => $current_children
                    ];
                }
                $current_header   = $line;
                $current_children = [];
            }
        }

        // Adiciona o último grupo se existir
        if ($current_header !== null && !empty($current_children)) {
            $items[] = [
                'type'  => 'expandable',
                'title' => $current_header,
                'items' => $current_children
            ];
        }

        return $items;
    }

    private static function checkAccess($user_level, $is_supervisor, $access_req): bool
    {
        if ($access_req === null) return true;
        
        $access_req = strtoupper(trim($access_req));
        
        if (is_numeric($access_req)) {
            return $user_level >= (int)$access_req;
        } elseif ($access_req === 'S') {
            return $is_supervisor;
        }
        return true;
    }
}
?>