<?php

namespace apis\v1;
use runPHP\ApiController, runPHP\Response;

/**
 * The projects API.
 */
class projects extends ApiController {

    /**
     * Get the projects, in the order they are shown.
     *
     * @param  array  $params  Request parameters.
     * @return Response        A response.
     */
    public function get ($params) {
        return new Response(array(
            'projects' => require(APP.'/data/projects.php')
        ));
    }

}
