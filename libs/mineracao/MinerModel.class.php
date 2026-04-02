<?php


class MinerModel
{
    use MagicData;

    private $server = 'http://localhost/';
    private $port = false;
    private $service = false;
    private $textField = 'text';
    private $confs = [];
    private $file;
    private $options = [
        'http' => [
            'header' => "Content-type: application/x-www-form-urlencoded\r\n",
            'headers_array' => [], // Array para facilitar a manipulação de cabeçalhos
            'method' => 'POST',
        ]
    ];

    public function __construct()
    {
        $this->_notSetAlowed[] = 'confs';
    }



    public function addParam($param, $data)
    {
        $this->confs[$param] = $data;
    }

    public function modifyOption($attr, $value)
    {
        $this->options['http'][$attr] = $value;
    }

    public function addHeader($header, $value)
    {
        // Adiciona ou substitui um cabeçalho HTTP
        $this->options['http']['header'] .= "$header: $value\r\n";
        $this->options['http']['headers_array'][$header] = $value;
    }

    public function processOptions($data)
    {
        if ($this->options['http']['header'] == 'Content-type: application/json') {
            $data = JSON::encode($data);
        } else {
            $data = http_build_query($data);
        }
        $this->options['http']['content'] = $data;
        return $this->options;
    }

    private function makeUrl()
    {
        $port = $this->port ? ':' . $this->port : '';
        $service = $this->service ? '/' . $this->service : '';
        return $this->server . $port . $service;
    }

    public function require($texto)
    {



        $data = $this->confs;

        $data[$this->textField] = $texto;


        $options = $this->processOptions($data);
        $url = $this->makeUrl();
        $method = $this->options['http']['method'];
        $headers = $this->options['http']['headers_array'];

        $context = stream_context_create($options);
        // Adiciona o Content-Type padrão se não foi sobrescrito
        if (!isset($headers['Content-type'])) {
            // Extrai o content-type da string de cabeçalho original
            preg_match('/Content-type: (.*)/', $this->options['http']['header'], $matches);
            if (isset($matches[1])) {
                $headers['Content-type'] = trim($matches[1]);
            }
        }

        $response = file_get_contents($this->makeUrl(), false, $context);

        // Delega a chamada para o ApiUtil
        $response = ApiUtil::request($url, $method, $data, $headers);

        // Processar a resposta
        if ($response !== false && !$this->possuiErros($response)) {
            // A requisição foi bem-sucedida, faça algo com a resposta
            return $response;
        } else {
            // A requisição falhou, trate o erro
            return false;
        }
    }

    private function possuiErros($texto)
    {
        $erros = [
            'Erro do cURL:',
            ' Failed to connect '
        ];
        foreach ($erros as $erro) {
            if (str_contains($texto, $erro) !== false) {
                return true;
            }
        }
        return false;
    }
}
