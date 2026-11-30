<?php
// Generated Code Do Not Modify
namespace admin\taghelpers;

class BasicTable extends \java\lang\Object_ implements \admin\taghelpers\BasicTableInterface {
    public $commonStrings = null;
    public static $jci_BasicTable = false;

    public static function jclinit() {
        if (self::$jci_BasicTable) {
            return;
        }
        self::$jci_BasicTable = true;
    }

    public function initFields_BasicTable() {
        $this->commonStrings = \org\allbinary\string\CommonStrings::getInstance_0();
        return $this;
    }

    public function jinit_BasicTable_0() {
        $this->jinit_Object_0();
        $this->initFields_BasicTable();
        return $this;
    }
    public function drop_0() {
        throw \JR::t((new \java\lang\RuntimeException())->jinit_RuntimeException_0());
    }
    public function create_0() {
        throw \JR::t((new \java\lang\RuntimeException())->jinit_RuntimeException_0());
    }
    public function restore_0() {
        throw \JR::t((new \java\lang\RuntimeException())->jinit_RuntimeException_0());
    }
    public function backup_0() {
        throw \JR::t((new \java\lang\RuntimeException())->jinit_RuntimeException_0());
    }
}

\admin\taghelpers\BasicTable::jclinit();

