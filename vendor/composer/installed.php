<?php return array(
    'root' => array(
        'name' => 'sofia/pizza-shop',
        'pretty_version' => '1.0.0+no-version-set',
        'version' => '1.0.0.0',
        'reference' => null,
        'type' => 'project',
        'install_path' => __DIR__ . '/../../',
        'aliases' => array(),
        'dev' => true,
    ),
    'versions' => array(
        'sofia/pizza-library' => array(
            'pretty_version' => 'dev-main',
            'version' => 'dev-main',
            'reference' => 'ca76f2ed6e0ed3e28c551b600f0fc4aa0f87d0ef',
            'type' => 'library',
            'install_path' => __DIR__ . '/../sofia/pizza-library',
            'aliases' => array(),
            'dev_requirement' => false,
        ),
        'sofia/pizza-shop' => array(
            'pretty_version' => '1.0.0+no-version-set',
            'version' => '1.0.0.0',
            'reference' => null,
            'type' => 'project',
            'install_path' => __DIR__ . '/../../',
            'aliases' => array(),
            'dev_requirement' => false,
        ),
    ),
);
