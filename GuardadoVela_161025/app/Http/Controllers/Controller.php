<?php

namespace App\Http\Controllers;
//use OpenAPI\Attributes as OA;


/**
 * @OA\OpenApi(
 * @OA\Info(
 *     version="1.0.0",
 *     title="Documentacion de API de Alexis Daniel Guardado Vela",
 *     description="API Desarrollada por Alexis Daniel Guardado Vela, para la Universidad Francisco Gavidia",
 *     @OA\Contact(
 *         email="alexisguardadovela@gmail.com"
 *     ),
 *     @OA\License(
 *         name="Apache 2.0",
 *         url="http://www.apache.org/Licenses/LICENSE-2.0.html")
 *     )
 * )
 * )
 * 
 * @OA\Server(
 *     url="http://localhost:8000/",
 *     description="Servidor para purebas"
 * )
 * 
 * 
 * @OA\Serber(
 *     url="http://jjcf.ejemplo.com",
 *     description="Servidor de produccion"
 * )
 * 
 * @OA\SecurityScheme(
 *   securityScheme="bearerAuth",
 *   type="http",
 *   scheme="bearer",
 *   name="Authorization",
 *   in="header"
 *   
 * )
 * 
 * @OA\Tag(
 *   name="Zonas",
 *   description="Proyecto de desarrollo de API para mantenimiento de tabla de bd Catalogos, especificamente para la tabla zona"
 * )
 * 
 */
abstract class Controller
{
    //
}
