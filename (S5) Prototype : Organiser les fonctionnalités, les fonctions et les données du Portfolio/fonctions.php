<?php

function get_projets()
{
    $contenu = file_get_contents(__DIR__ . '/data/projets.json');
    $projets = json_decode($contenu, true);

    return $projets;
}
function get_links()
{
    return [
        ['titre' => 'about', 'lien' => '#about'],
        ['titre' => 'projets', 'lien' => '#projects'],
        ['titre' => 'contact', 'lien' => '#contact']
    ];
}
function get_contacts()
{
    return [
        ['titre' => 'github', 'lien' => '#'],
        ['titre' => 'email', 'lien' => '#'],
        ['titre' => 'linkedin', 'lien' => '#']
    ];
}
