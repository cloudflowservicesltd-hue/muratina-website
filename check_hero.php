<?php
require 'vendor/autoload.php';
use App\Models\SiteSetting;

echo "Hero group settings:\n";
$heroSettings = SiteSetting::where('group', 'hero')->get();
foreach($heroSettings as $s) {
    echo "  {$s->key}: {$s->value}\n";
}

echo "\nAbout group settings:\n";
$aboutSettings = SiteSetting::where('group', 'about')->get();
foreach($aboutSettings as $s) {
    echo "  {$s->key}: {$s->value}\n";
}

echo "\nContact page group settings:\n";
$contactPageSettings = SiteSetting::where('group', 'contact_page')->get();
foreach($contactPageSettings as $s) {
    echo "  {$s->key}: {$s->value}\n";
}

echo "\nFooter group settings:\n";
$footerSettings = SiteSetting::where('group', 'footer')->get();
foreach($footerSettings as $s) {
    echo "  {$s->key}: {$s->value}\n";
}