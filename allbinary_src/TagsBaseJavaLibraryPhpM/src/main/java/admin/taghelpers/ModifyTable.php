<?php
// Generated Code Do Not Modify
namespace admin\taghelpers;

class ModifyTable extends \java\lang\Object_ implements \admin\taghelpers\ModifyTableInterface {
    public $commonStrings = null;
    public $tagStrings = null;
    public static $jci_ModifyTable = false;

    public static function jclinit() {
        if (self::$jci_ModifyTable) {
            return;
        }
        self::$jci_ModifyTable = true;
    }

    public function initFields_ModifyTable() {
        $this->commonStrings = \org\allbinary\string\CommonStrings::getInstance_0();
        $this->tagStrings = \tags\TagStrings::getInstance_0();
        return $this;
    }

    public function jinit_ModifyTable_0() {
        $this->jinit_Object_0();
        $this->initFields_ModifyTable();
        return $this;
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

\admin\taghelpers\ModifyTable::jclinit();

