<?php 

declare(strict_types=1);

function render_template(string $template, array $data = []) 
{
    extract($data);
    require __DIR__ . "/templates/$template.php";

}


function get_data($url) : array 
{
    $result = file_get_contents($url);
    $data = json_decode($result, true);
    return $data;
}


function get_until_day($data) : string
{

    return match (true)
    {
    $data === 0  => "Se estrena hoy!",
    $data === 1  => "Se estrena mañana!",
    $data < 7    => "Se estrena esta semana!",
    $data < 30   => "Se estrena este mes!",
    default      => "Se estrena en $data días!"
    };

}

function get_until_day_following_production($following_production) : string 
{
    return "La proxima pelicula se estrena en " . $following_production["days_until"] . " días.";
}
?>