<?php
// Generated Code Do Not Modify
namespace org\allbinary\data\tree\dom;

class DomData extends \java\lang\Object_ {
    public static $jci_DomData = false;
    public static $ID = 'id';
    public static $CHILD = 'child';
    public static $NAME = 'name';
    public static $VALUE = 'value';
    public static $INDEX = 'index';

    public static function jclinit() {
        if (self::$jci_DomData) {
            return;
        }
        self::$jci_DomData = true;
    }

    public function initFields_DomData() {
        return $this;
    }
    public function jinit_DomData_0() {
        $this->jinit_Object_0();
        $this->initFields_DomData();
        return $this;
    }
}

\org\allbinary\data\tree\dom\DomData::jclinit();

