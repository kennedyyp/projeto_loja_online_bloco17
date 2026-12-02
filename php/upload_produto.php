
<?php

function uploadProduto($arquivo) {

    // Verifica se o upload ocorreu corretamente
    if ($arquivo['error'] !== UPLOAD_ERR_OK) {
        return false;
    }


    // Limite de 2 MB
    if ($arquivo['size'] > 2 * 1024 * 1024) {
        return false;
    }


    // Verifica o tipo real do arquivo
    $finfo = finfo_open(FILEINFO_MIME_TYPE);

    $mime = finfo_file(
        $finfo,
        $arquivo['tmp_name']
    );

    finfo_close($finfo);


    // Extensões permitidas
    $permitidos = [
        'image/jpeg' => 'jpg',
        'image/png' => 'png'
    ];

    if (!isset($permitidos[$mime])) {
        return false;
    }


    // Gera um nome único
    $nome = bin2hex(random_bytes(16));

    $nome .= '.' . $permitidos[$mime];


    // Define o destino
    $diretorio = __DIR__ . '/../uploads/produtos/';

    $destino = $diretorio . $nome;


    // Move o arquivo para o diretório definitivo
    if (!move_uploaded_file(
        $arquivo['tmp_name'],
        $destino
    )) {
        return false;
    }


    // Retorna o caminho para salvar no MySQL
    return 'uploads/produtos/' . $nome;
}
