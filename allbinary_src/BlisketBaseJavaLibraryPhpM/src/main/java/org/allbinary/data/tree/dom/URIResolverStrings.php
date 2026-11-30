<?php
// Generated Code Do Not Modify
namespace org\allbinary\data\tree\dom;

class URIResolverStrings extends \java\lang\Object_ {
    public $IMPORT_URL = null;
    public $ATTEMPT = null;
    public $BASE = null;
    public $NEW_PATH = null;
    public $NOTE = null;
    public $URL_GLOBAL = null;
    public $REQUIRED_EXTENSION = null;
    public $RESOLVE = null;
    public static $jci_URIResolverStrings = false;
    public static $instance = null;

    public static function jclinit() {
        if (self::$jci_URIResolverStrings) {
            return;
        }
        self::$jci_URIResolverStrings = true;
        self::$instance = (new \org\allbinary\data\tree\dom\URIResolverStrings())->jinit_URIResolverStrings_0();
    }

    public function initFields_URIResolverStrings() {
        $this->IMPORT_URL = '/{import url}';
        $this->ATTEMPT = 'attempt to use xsl:import: href=';
        $this->BASE = "\nBase= ";
        $this->NEW_PATH = "\nNew path= ";
        $this->NOTE = "\nNote: ";
        $this->URL_GLOBAL = ' is a urlglobal';
        $this->REQUIRED_EXTENSION = "\nRequired Extension: ";
        $this->RESOLVE = 'resolve';
        return $this;
    }

    public function jinit_URIResolverStrings_0() {
        $this->jinit_Object_0();
        $this->initFields_URIResolverStrings();
        return $this;
    }
    public static function getInstance_0() {
        return self::$instance;
    }
}

\org\allbinary\data\tree\dom\URIResolverStrings::jclinit();

