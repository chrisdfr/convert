<?php

/**
 * Convert.php
 */

declare(strict_types=1);

namespace ChrisDfr\Convert;

use ChrisDfr\GetOptions\GetOptions;
use ChrisDfr\UnitConvert\Mass\Mass;
use ChrisDfr\UnitConvert\Temperature\Temperature;
use RuntimeException;

class Convert
{
    /**
     * Version de l'application
     */
    const VERSION = "0.0.1-alpha";

    /**
     * Chaine de caractères des options courtes
     */
    private string $shortOptions = "q";

    /**
     * Tableau des options longues
     */
    private array $longOptions = ["quiet", "help", "version"];

    /**
     * Mode silencieux
     */
    private bool $quiet = false;

    /**
     * Lance le script
     * 
     * @return void
     */
    public function run(): void
    {
        // Récupération des options
        $options = GetOptions::options($this->shortOptions, $this->longOptions);


        foreach($options as $opts) {
            if(array_key_exists("help", $opts)) {
                $this->usage();
            }

            if(array_key_exists("version", $opts)) {
                $this->version();
            }

            foreach($opts as $opt => $value) {
                switch($opt) {
                    case 'q': 
                    case 'quiet':
                        $this->quiet = true;
                        break;
                }
            }
        }
        
        if(empty(GetOptions::$positional)) {
            throw new RuntimeException("Argument manquant.");
        }

        $this->analyse();
    }   

    /**
     * @return void
     */
    private function analyse(): void
    {
        $pattern = '#^([0-9]+([.|,][0-9]+)*)([a-zA-Z]+)/([a-zA-Z]+)$#';
        $arg = GetOptions::$positional[0];

        if(preg_match($pattern, $arg, $matches)) {
            $value = (float)$matches[1];
            $from = strtoupper($matches[3]);
            $to = strtoupper($matches[4]);

            if(in_array($from, ['C', 'K', 'F'])) {
                $result = Temperature::convert($value, $from, $to);
                $from = '°' . $from;
                $to = '°' . $to;
            }
            elseif(in_array($from, ['MG', 'CG', 'DG', 'G', 'DAG', 'HG', 'KG', 'T'])) {
                $result = Mass::convert($value, $from, $to, 6);
            }
            else {
                throw new RuntimeException("Echec de l'analyse de la chaine: $arg");
            }
        }
        else {
            throw new RuntimeException("Echec de l'analyse de la chaine: $arg");
        }
        
        echo match($this->quiet) {
            true => $result,
            default => $value . $from . ' equivaux à ' . $result . $to,
        };
    }

    /**
     * Afficher l'aide et quitter
     * 
     * @return never
     */
    private function usage(): never
    {
        echo "convert.php
Utilisation: convert.php [OPTIONS] [Valeur][Base]/[Conversion]
Convetit la VALEUR d'une unité de BASE en une unité de CONVERSION
Convertit des unités de températures, distances, poids, vitesses.

Options:
    -v, --verbose   : mode verbeux.
    -q, --quiet     : mode silence.
    --help          : afficher l'aide et quitter.
    --version       : afficher des informations de version et quitter.

Exemple d'utilisation: 
    convert.php 22°C/°K   --- Convertit 22° Celsius en Kelvin
    convert.php 120kg/T   --- Convertit 120 Kilogrammes en Tonne
";
        exit(0);
    }

    /**
     * Afficher des informations de version et quitter
     * 
     * @return never
     */
    private function version(): never
    {
        echo "convert.php version " . self::VERSION . "
Licence GPLv3+ : GNU GPL version 3 ou ultérieure <https://gnu.org/licenses/gpl.html>
Logiciel libre : vous êtes libre de le modifier ou de le redistribuer.
Il n'y a AUCUNE GARANTIE, dans les limites permises par la loi.

Ecrit par Christophe Dufour
";
        exit(0);
    }
}
