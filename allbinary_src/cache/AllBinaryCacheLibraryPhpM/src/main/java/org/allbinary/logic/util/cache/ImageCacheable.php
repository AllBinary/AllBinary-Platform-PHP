<?php
// Generated Code Do Not Modify
namespace org\allbinary\logic\util\cache;

class ImageCacheable extends \java\lang\Object_ {
    public $name = null;
    public static $jci_ImageCacheable = false;

    public static function jclinit() {
        if (self::$jci_ImageCacheable) {
            return;
        }
        self::$jci_ImageCacheable = true;
    }

    public function initFields_ImageCacheable() {
        $this->name = \org\allbinary\logic\string\StringUtil::getInstance_0()->EMPTY_STRING;
        return $this;
    }
    public function jinit_ImageCacheable_2($name, $anyType) {
        $this->jinit_Object_0();
        $this->initFields_ImageCacheable();
        return $this;
    }
    public function getKey_0() {
        return $this->name;
    }
    public function toString_0() {
        return $this->name;
    }
}

\org\allbinary\logic\util\cache\ImageCacheable::jclinit();

