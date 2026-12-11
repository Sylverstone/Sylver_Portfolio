<?php

namespace Class;

use Symfony\Component\Yaml\Exception\ParseException;
use Symfony\Component\Yaml\Yaml;
#[\Attribute]
class Route
{

    public string $path;

    /**@var string[] $methods*/
    public array $methods;

    public string $alias;

    /**
     * @param string $path
     * @param string[] $methods
     */
    function __construct(string $path, array $methods = ["GET"], string $alias = "")
    {
        $this->path = $path;
        $this->methods = $methods;

        if(strlen($alias) === 0){
            $this->alias = $path;
        }
        else
        {
            $this->alias = $alias;
        }

        try {
            $origin_yaml = Yaml::parse(file_get_contents("./Config/alias.yml")) ?? [];
        }
        catch (ParseException|\Exception $e)
        {
            $origin_yaml = [];
        }

        if(array_key_exists($this->alias, $origin_yaml))
            return;

        $val = [
            $this->alias => $path,
        ];

        $new_yaml = array_merge($origin_yaml,$val);

        $yaml = Yaml::dump($new_yaml);

        file_put_contents("./Config/alias.yml", $yaml);
    }
}