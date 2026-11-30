<?php
// Generated Code Do Not Modify
namespace org\allbinary\game\configuration\feature;

class Feature extends \java\lang\Object_ {
    public $name = null;
    public static $jci_Feature = false;
    public static $hashtable = null;

    public static function jclinit() {
        if (self::$jci_Feature) {
            return;
        }
        self::$jci_Feature = true;
        self::$hashtable = \org\allbinary\logic\StdUtil::getInstance_0()->createHashtable_0();
    }

    public function initFields_Feature() {
        return $this;
    }
    public function jinit_Feature_1($name) {
        $this->jinit_Object_0();
        $this->initFields_Feature();
        $this->name = $name;
        \org\allbinary\game\configuration\feature\Feature::add_2($name, $this);
        \org\allbinary\game\configuration\event\ChangedGameFeatureListener::getInstance_0()->add_1($this);
        return $this;
    }
    public static function getInstance_1($name) {
        return self::$hashtable->get_1($name);
    }
    public static function add_2($name, $gameFeature) {
        self::$hashtable->put_2($name, $gameFeature);
    }
    public function toString_0() {
        return $this->getName_0();
    }
    public function getName_0() {
        return $this->name;
    }
}

\org\allbinary\game\configuration\feature\Feature::jclinit();

