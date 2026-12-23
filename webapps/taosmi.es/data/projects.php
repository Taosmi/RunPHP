<?php

/**
 * The projects shown on the home page, in order.
 *
 *   name      A project name.
 *   subtitle  The second line of the name (optional).
 *   text      A short description.
 *   scene     The colours of the section: night, sky or blue.
 *   image     An image URL, for example a screenshot (optional).
 *   size      The width and the height of the image.
 *   alt       What the image shows, for those who cannot see it.
 *   art       A drawing to show when there is no image: /artGame or /artFilm (optional).
 *   code      A code sample to show when there is no image nor art (optional).
 *   url       A link to the project (optional).
 *   link      The text of the link (optional).
 */
return array(
    array(
        'name' => 'Last Oportunity',
        'text' => 'Un videojuego hecho con Godot. En marcha.',
        'scene' => 'night',
        'image' => '/webapps/taosmi.es/statics/imgs/last-oportunity.webp',
        'size' => array(900, 640),
        'alt' => 'Un caballero junto a una caravana y un enemigo con una antorcha que lo persigue, en pixel art'
    ),
    array(
        'name' => 'Cloe & Dropi',
        'subtitle' => 'y el caso del niño de los deberes',
        'text' => 'Un corto en 3D hecho con Blender. En marcha.',
        'scene' => 'sky',
        'image' => '/webapps/taosmi.es/statics/imgs/cloe-dropi.webp',
        'size' => array(1500, 627),
        'alt' => 'Cloe y Dropi, con una linterna, en un aula de noche'
    ),
    array(
        'name' => 'RunPHP',
        'text' => 'Un framework web en PHP. La lógica vive en una API REST y el HTML queda lo más limpio posible. Esta página funciona con él.',
        'scene' => 'blue',
        'url' => 'https://github.com/Taosmi/RunPHP',
        'link' => 'Ver RunPHP en GitHub',
        'code' => <<<'CODE'
class saying extends ApiController {

    public function get ($params) {
        $sayings = $this->repository('domain\Saying');
        $sayings->paginate(1);
        return new Response(array(
            'saying' => $sayings->findOne(null, 'RAND()')
        ));
    }
}
CODE
    ),
);
