<?php

require_once 'fonctions.php';

$projets = get_projets();
$links = get_links();
$contacts = get_contacts();

require_once 'index-template.php';
