<?php
// Generated Code Do Not Modify
namespace org\allbinary\input\automation\module;

class DefaultListModelHelper extends \java\lang\Object_ {
    public $defaultListModel = null;
    public $vector = null;
    public static $jci_DefaultListModelHelper = false;

    public static function jclinit() {
        if (self::$jci_DefaultListModelHelper) {
            return;
        }
        self::$jci_DefaultListModelHelper = true;
    }

    public function initFields_DefaultListModelHelper() {
        return $this;
    }
    public function jinit_DefaultListModelHelper_0() {
        $this->jinit_Object_0();
        $this->initFields_DefaultListModelHelper();
        $this->vector = (new \org\allbinary\util\BasicArrayListD())->jinit_BasicArrayListD_0();
        $this->defaultListModel = (new \org\allbinary\input\automation\module\DefaultListModel())->jinit_DefaultListModel_0();
        return $this;
    }
    public function initDefaultModelList_0() {
        $this->defaultListModel = (new \org\allbinary\input\automation\module\DefaultListModel())->jinit_DefaultListModel_0();
        $size = $this->vector->size_0();
        $index = 0;
        for (; ($index < $size); $index = \JR::i32($index + 1)) {
            $moduleName = $this->vector->get_1($index);
            $this->defaultListModel->addElement_1($moduleName);
        }
    }
    public function getListModel_0() {
        return $this->defaultListModel;
    }
    public function add_1($string) {
        $this->vector->add_1($string);
    }
    public function remove_1($string) {
        $this->vector->remove_1($string);
    }
}

\org\allbinary\input\automation\module\DefaultListModelHelper::jclinit();

