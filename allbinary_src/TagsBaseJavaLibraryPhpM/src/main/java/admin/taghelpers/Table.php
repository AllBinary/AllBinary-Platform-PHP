<?php
// Generated Code Do Not Modify
namespace admin\taghelpers;

class Table extends \java\lang\Object_ implements \admin\taghelpers\TableInterface {
    public $commonStrings = null;
    public static $jci_Table = false;

    public static function jclinit() {
        if (self::$jci_Table) {
            return;
        }
        self::$jci_Table = true;
    }

    public function initFields_Table() {
        $this->commonStrings = \org\allbinary\string\CommonStrings::getInstance_0();
        return $this;
    }

    public function jinit_Table_0() {
        $this->jinit_Object_0();
        $this->initFields_Table();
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
    public function insert_0() {
        throw \JR::t((new \java\lang\RuntimeException())->jinit_RuntimeException_0());
    }
    public function delete_0() {
        throw \JR::t((new \java\lang\RuntimeException())->jinit_RuntimeException_0());
    }
    public function update_0() {
        throw \JR::t((new \java\lang\RuntimeException())->jinit_RuntimeException_0());
    }
}

\admin\taghelpers\Table::jclinit();

