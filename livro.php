<?php
class Livro{
    public $titulo;
    public $autor;

    public function __construct($titulo, $autor){
        $this->titulo = $titulo;
        $this->autor = $autor;
    }

    public function exibirInfo(){
        echo "Título: " . $this->titulo . " - Autor: " . $this->autor . "<br>";
    }
}

$livro1 = new Livro("Dom Casmurro", "Machado de Assis");
$livro2 = new Livro("O Pequeno Principe", "Antoine de Saint-Exupery");
$livro3 = new Livro("Harry Potter", "J.K. Rowling");

$livros = [$livro1, $livro2, $livro3];
foreach ($livros as $livro){
    $livro->exibirInfo();
}
?>