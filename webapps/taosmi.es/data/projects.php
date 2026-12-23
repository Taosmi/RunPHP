<?php

/**
 * The projects shown on the home page, in order. The first one is featured.
 *
 *   name  A project name.
 *   text  A short description.
 *   url   A link to the project.
 *   link  The text of the link.
 *   tags  A list of technologies (optional).
 *   code  A code sample, shown only for the featured project (optional).
 */
return array(
    array(
        'name' => 'RunPHP',
        'text' => 'Un framework web en PHP. La lógica vive en una API REST y el HTML queda lo más limpio posible. Esta página funciona con él.',
        'url' => 'https://github.com/Taosmi/RunPHP',
        'link' => 'Ver RunPHP en GitHub',
        'tags' => array('PHP 8', 'API REST', 'Licencia Apache 2.0'),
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
