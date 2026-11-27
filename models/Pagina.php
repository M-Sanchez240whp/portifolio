<?php
// MODEL: disponibiliza os dados das páginas.
class Pagina
{
    public function buscar(string $slug): ?array
    {
        $paginas = [
            'inicio' => [
                'slug' => 'inicio',
                'titulo' => 'Meu nome é Martin Sanchez Correa.',
                'descricao' => 'Eu estou cursando técnico em informática para internet integrado ao ensino médio e gosto muito do automobilismo..'
            ],
            'sobre' => [
                'slug' => 'sobre',
                'titulo' => 'Sobre o projeto',
                'descricao' => 'Conheça como Model, View e Controller trabalham juntos.'
            ],
            'contato' => [
                'slug' => 'contato',
                'titulo' => 'Contato',
                'descricao' => 'Uma terceira página para demonstrar a navegação.'
            ]
        ];

        return $paginas[$slug] ?? null;
    }
}
