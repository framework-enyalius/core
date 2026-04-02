<?php
use MinerModel;

trait MineradoresPadraoTrait
{
    /**
     * Retorna as definições base que todo projeto Enyalius pode usar.
     */
    protected function getDefinicoesBase(): array
    {
        $mineradores = [];



        $sobek = new MinerModel();
        $sobek->service = 'bigSobek.php';
        $sobek->file = 'sobekv1.txt';
        $sobek->textField = 'data';
        $sobek->addParam('args', '{"lang":"pt-br","return":"JSON", "nTerms": 10, "minTerms":4}');
        $mineradores['sobek'] = $sobek;

        $freeling = new MinerModel();
        $freeling->file = 'freeling.txt';
        $mineradores['freeling'] = $freeling;

        $languageTool = new MinerModel();
        $languageTool->file = 'languageTool.txt';
        $languageTool->addParam('language', 'pt-br');
        $languageTool->addParam('level', 'picky');
        $languageTool->service = 'v2/check';
        $mineradores['languageTool'] = $languageTool;

        $languageDetector = new MinerModel();
        $languageDetector->file = 'lang.txt';
        $languageDetector->addParam('language', 'auto');
        $languageDetector->service = 'v2/check';
        $mineradores['languageDetector'] = $languageDetector;

        $yake = new MinerModel();
        $yake->file = 'yake.txt';
        $yake->service = 'yake/';
        $yake->modifyOption('header', 'Content-type: application/json');
        $yake->addParam('language', 'pt');
        $yake->addParam('number_of_keywords', 15);
        $yake->addParam('max_ngram_size', 3);
        $mineradores['yake'] = $yake;

        $nilcmetrix = new MinerModel();
        $nilcmetrix->file = 'nilcmetrix.txt';
        $mineradores['nilcmetrix'] = $nilcmetrix;

        return $mineradores;
    }
}