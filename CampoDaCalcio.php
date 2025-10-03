<?php

class CampoDaCalcio
{
    private string $nome;
    private int $spettatori;
    private string $url;

    public function __construct(string $nome, int $spettatori, string $url){
        $this->nome = $nome;
        $this->spettatori = $spettatori;
        $this->url = $url;
    }

    public function getNome(): string
    {
        return $this->nome;
    }

    public function setNome(string $nome): void
    {
        $this->nome = $nome;
    }

    public function getUrl(): string
    {
        return $this->url;
    }

    public function setUrl(string $url): void
    {
        $this->url = $url;
    }

    public function getSpettatori(): int
    {
        return $this->spettatori;
    }

    public function setSpettatori(int $spettatori): void
    {
        $this->spettatori = $spettatori;
    }

    public function __toString()
    {
        return "{$this->getNome()}, {$this->getUrl()}, {$this->getSpettatori()}";
    }


}