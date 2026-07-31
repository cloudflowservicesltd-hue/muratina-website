<?php
require 'vendor/autoload.php';

use Illuminate\Database\Capsule\Manager as DB;

\$c = new DB;
\$c->addConnection([
    'driver' => 'mysql',
    'host' => '127.0.0.1',
    'database' => 'muratina',
    'username' => 'root',
    'password' => '',
]);
\$c->setAsGlobal();
\$c->bootstrap();

\$products = \$c->table('products')->orderBy('sort')->get();
echo "Found " . count(\$products) . " products\n";
foreach (\$products as \$p) {
    echo "- {\$p->name} (size: {\$p->size}) - Price: {\$p->currency} {\$p->price}\n";
}
?>