<?php
// Generated Code Do Not Modify
namespace org\allbinary\graphics\form;

class ABCustomForm extends \org\allbinary\graphics\form\CustomScreen {
    public $logUtil = null;
    public $commonStrings = null;
    public static $jci_ABCustomForm = false;

    public static function jclinit() {
        if (self::$jci_ABCustomForm) {
            return;
        }
        self::$jci_ABCustomForm = true;
    }

    public function initFields_ABCustomForm() {
        $this->logUtil = \org\allbinary\logic\communication\log\LogUtil::getInstance_0();
        $this->commonStrings = \org\allbinary\string\CommonStrings::getInstance_0();
        return $this;
    }
    public function jinit_ABCustomForm_4($title, $items, $backgroundBasicColor, $foregroundBasicColor) {
        $this->jinit_CustomScreen_0();
        $this->initFields_ABCustomForm();
        return $this;
    }
    public function getAllitems_0() {
        return \JR::newArray(0, null);
    }
    public function size_0() {
        return 0;
    }
    public function setSelectedIndex_1($index) {
    }
    public function getSelectedIndex_0() {
        return 0;
    }
    public function deleteAll_0() {
    }
    public function delete_1($itemNum) {
    }
    public function append_1($item) {
        return -1;
    }
    public function insert_2($itemNum, $item) {
    }
    public function set_2($itemNum, $item) {
    }
    public function get_1($itemNum) {
        return \org\allbinary\graphics\form\item\ABCustomItem::getNullInstance_0();
    }
    public function getWidth_0() {
        throw \JR::t((new \java\lang\RuntimeException())->jinit_RuntimeException_0());
    }
    public function paint_1($graphics) {
    }
    public function getTitle_0() {
        return \org\allbinary\logic\string\StringUtil::getInstance_0()->EMPTY_STRING;
    }
}

\org\allbinary\graphics\form\ABCustomForm::jclinit();

