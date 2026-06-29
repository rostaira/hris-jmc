<?php

header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');

echo json_encode([
    'openapi' => '3.0.0',
    'info' => [
        'title' => 'API Tunjangan Kepegawaian',
        'version' => '1.0.0',
        'description' => 'API untuk perhitungan tunjangan pegawai'
    ],
    'servers' => [
        ['url' => 'http://localhost/prototipe-jmc-admin-ui-main/web/api']
    ],
    'components' => [
        'securitySchemes' => [
            'bearerAuth' => [
                'type' => 'http',
                'scheme' => 'bearer',
                'bearerFormat' => 'JWT'
            ]
        ],
        'schemas' => [
            'Tunjangan' => [
                'type' => 'object',
                'properties' => [
                    'id' => ['type' => 'integer'],
                    'pegawai_id' => ['type' => 'integer'],
                    'transport' => ['type' => 'number'],
                    'makan' => ['type' => 'number'],
                    'bonus' => ['type' => 'number'],
                    'total' => ['type' => 'number'],
                    'bulan' => ['type' => 'string', 'format' => 'date'],
                    'created_at' => ['type' => 'string', 'format' => 'date-time']
                ]
            ]
        ]
    ],
    'paths' => [
        '/tunjangan' => [
            'get' => [
                'summary' => 'Daftar tunjangan',
                'security' => [['bearerAuth' => []]],
                'parameters' => [
                    ['name' => 'page', 'in' => 'query', 'schema' => ['type' => 'integer'], 'example' => 1],
                    ['name' => 'limit', 'in' => 'query', 'schema' => ['type' => 'integer'], 'example' => 10]
                ],
                'responses' => [
                    '200' => ['description' => 'Success'],
                    '401' => ['description' => 'Unauthorized']
                ]
            ],
            'post' => [
                'summary' => 'Hitung tunjangan',
                'security' => [['bearerAuth' => []]],
                'requestBody' => [
                    'required' => true,
                    'content' => [
                        'application/json' => [
                            'schema' => [
                                'type' => 'object',
                                'properties' => [
                                    'pegawai_id' => ['type' => 'integer'],
                                    'transport' => ['type' => 'number'],
                                    'makan' => ['type' => 'number'],
                                    'bonus' => ['type' => 'number'],
                                    'bulan' => ['type' => 'string', 'format' => 'date']
                                ],
                                'required' => ['pegawai_id', 'transport', 'makan', 'bulan']
                            ]
                        ]
                    ]
                ],
                'responses' => [
                    '201' => ['description' => 'Tunjangan berhasil dihitung'],
                    '400' => ['description' => 'Validasi gagal'],
                    '401' => ['description' => 'Unauthorized']
                ]
            ]
        ],
        '/tunjangan/{id}' => [
            'get' => [
                'summary' => 'Detail tunjangan',
                'security' => [['bearerAuth' => []]],
                'parameters' => [
                    ['name' => 'id', 'in' => 'path', 'required' => true, 'schema' => ['type' => 'integer']]
                ],
                'responses' => [
                    '200' => ['description' => 'Success'],
                    '404' => ['description' => 'Data tidak ditemukan']
                ]
            ],
            'put' => [
                'summary' => 'Update tunjangan',
                'security' => [['bearerAuth' => []]],
                'parameters' => [
                    ['name' => 'id', 'in' => 'path', 'required' => true, 'schema' => ['type' => 'integer']]
                ],
                'requestBody' => [
                    'required' => true,
                    'content' => [
                        'application/json' => [
                            'schema' => [
                                'type' => 'object',
                                'properties' => [
                                    'transport' => ['type' => 'number'],
                                    'makan' => ['type' => 'number'],
                                    'bonus' => ['type' => 'number']
                                ]
                            ]
                        ]
                    ]
                ],
                'responses' => [
                    '200' => ['description' => 'Update berhasil'],
                    '400' => ['description' => 'Validasi gagal']
                ]
            ],
            'delete' => [
                'summary' => 'Hapus tunjangan',
                'security' => [['bearerAuth' => []]],
                'parameters' => [
                    ['name' => 'id', 'in' => 'path', 'required' => true, 'schema' => ['type' => 'integer']]
                ],
                'responses' => [
                    '200' => ['description' => 'Hapus berhasil']
                ]
            ]
        ]
    ]
]);
