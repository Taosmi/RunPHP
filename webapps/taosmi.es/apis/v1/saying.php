<?php

namespace apis\v1;
use runPHP\ApiController, runPHP\Response;
use domain\Saying as oSaying;

/**
 * The saying API.
 */
class saying extends ApiController {

    /**
     * Get a random saying from the repository.
     *
     * @param  array  $params  Request parameters.
     * @return Response        A response.
     */
    public function get ($params) {
        $sayings = $this->repository('domain\Saying');
        $sayings->paginate(1);
        return new Response(array(
            'saying' => $sayings->findOne(null, 'RAND()')
        ));
    }

}