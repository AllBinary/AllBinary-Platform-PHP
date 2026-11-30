<?php
// Generated Code Do Not Modify
namespace org\allbinary\util;

class HashtableUtil extends \java\lang\Object_ {
    public $enumerationUtil = null;
    public static $jci_HashtableUtil = false;
    public static $instance = null;

    public static function jclinit() {
        if (self::$jci_HashtableUtil) {
            return;
        }
        self::$jci_HashtableUtil = true;
        self::$instance = (new \org\allbinary\util\HashtableUtil())->jinit_HashtableUtil_0();
    }

    public function initFields_HashtableUtil() {
        $this->enumerationUtil = \org\allbinary\util\EnumerationUtil::getInstance_0();
        return $this;
    }

    public function jinit_HashtableUtil_0() {
        $this->jinit_Object_0();
        $this->initFields_HashtableUtil();
        return $this;
    }
    public static function getInstance_0() {
        return self::$instance;
    }
    public function putAll_2($fromHashtable, $hashtable) {
        $enumeration = $fromHashtable->keys_0();
        $keyCanBeNull = null;
        $valueCanBeNull = null;
        while ($this->enumerationUtil->hasMoreElements_1($enumeration)) {
            $keyCanBeNull = $this->enumerationUtil->nextElement_1($enumeration);
            $valueCanBeNull = $hashtable->get_1($keyCanBeNull);
            if (($valueCanBeNull === null)) {
            } else {
                $hashtable->put_2($keyCanBeNull, $valueCanBeNull);
            }
        }
    }
    public function getKeysAsArray_1($hashtable) {
        $objectArray = \JR::newArray($hashtable->size_0(), null);
        $index = 0;
        $enumeration = $hashtable->keys_0();
        while ($this->enumerationUtil->hasMoreElements_1($enumeration)) {
            $objectArray[\JR::postInc($index, +1, 'INT')] = $this->enumerationUtil->nextElement_1($enumeration);
        }
        return $objectArray;
    }
    public function getKeysAsList_1($hashtable) {
        $list = (new \org\allbinary\util\BasicArrayListS())->jinit_BasicArrayListS_1($hashtable->size_0());
        $enumeration = $hashtable->keys_0();
        while ($this->enumerationUtil->hasMoreElements_1($enumeration)) {
            $list->add_1($this->enumerationUtil->nextElement_1($enumeration));
        }
        return $list;
    }
}

\org\allbinary\util\HashtableUtil::jclinit();

