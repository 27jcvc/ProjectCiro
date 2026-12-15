<?php
/** Datos de una joya para la tarjeta del catálogo. No abre conexiones ni genera HTML. */
class Article
{
    private $id;
    private $title;
    private $cos;
    private $preu;
    private $imatge;
    private $disponible;
    private $stock;

    public function __construct($id, $title, $cos, $preu, $imatge, $disponible = 1, $stock = 0)
    {
        $this->id = $id;
        $this->title = $title;
        $this->cos = $cos;
        $this->preu = $preu;
        $this->imatge = $imatge;
        $this->disponible = (bool) $disponible;
        $this->stock = (int) $stock;
    }

    public function id(): string
    {
        return $this->id;
    }

    public function title(): string
    {
        return $this->title;
    }

    public function cos(): string
    {
        return $this->cos;
    }

    public function preu(): float
    {
        return (float) $this->preu;
    }

    public function imatge(): ?string
    {
        return $this->imatge;
    }

    public function disponible(): bool
    {
        return $this->disponible;
    }

    public function stock(): int
    {
        return $this->stock;
    }
}
