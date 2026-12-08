<?php

function hMenu($value)
{
    return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8');
}

// Hiển thị danh mục cha trong form
function inTuyChonCha(array $menus, int $idCha = 0, int $cap = 0): void
{
    foreach ($menus as $menu) {
        if ((int)$menu['idcha'] === $idCha) {
            echo '<option value="' . (int)$menu['id'] . '">';
            echo str_repeat('-- ', $cap);
            echo hMenu($menu['ten_menu']);
            echo '</option>';

            inTuyChonCha($menus, (int)$menu['id'], $cap + 1);
        }
    }
}

// Hiển thị menu nhiều cấp
function inMenu(array $menus, int $idCha = 0): void
{
    $children = [];

    foreach ($menus as $menu) {
        if ((int)$menu['idcha'] === $idCha) {
            $children[] = $menu;
        }
    }

    if (empty($children)) {
        return;
    }

    echo '<ul class="menu-list">';

    foreach ($children as $menu) {
        echo '<li>';

        $url = trim($menu['url'] ?? '');

        if ($url !== '') {
            echo '<a href="' . hMenu($url) . '">';
            echo hMenu($menu['ten_menu']);
            echo '</a>';
        } else {
            echo '<span>' . hMenu($menu['ten_menu']) . '</span>';
        }

        inMenu($menus, (int)$menu['id']);

        echo '</li>';
    }

    echo '</ul>';
}
