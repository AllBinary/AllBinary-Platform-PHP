<?php
// Generated Code Do Not Modify
namespace org\allbinary\business\category;

class CategoryData extends \java\lang\Object_ {
    public $PARENT = null;
    public $NAME = null;
    public $PATH = null;
    public $LABEL = null;
    public $VIEW = null;
    public $LEVEL = null;
    public $REQUEST = null;
    public $ROOTCATEGORY = null;
    public $UNCRYPTED_EXTENSION = null;
    public $ENCRYPTED_EXTENSION = null;
    public static $jci_CategoryData = false;
    public static $instance = null;

    public static function jclinit() {
        if (self::$jci_CategoryData) {
            return;
        }
        self::$jci_CategoryData = true;
        self::$instance = (new \org\allbinary\business\category\CategoryData())->jinit_CategoryData_0();
    }

    public function initFields_CategoryData() {
        $this->PARENT = 'CATEGORY_PARENT';
        $this->NAME = 'CATEGORY_NAME';
        $this->PATH = 'CATEGORY_PATH';
        $this->LABEL = 'CATEGORY_LABEL';
        $this->VIEW = 'CATEGORY_VIEW_CATEGORY';
        $this->LEVEL = 'CATEGORY_LEVEL';
        $this->REQUEST = 'request';
        $this->ROOTCATEGORY = 'Category';
        $this->UNCRYPTED_EXTENSION = \org\allbinary\logic\io\file\CommonDataFileStrings::getInstance_0()->UNCRYPTED_EXTENSION;
        $this->ENCRYPTED_EXTENSION = \org\allbinary\logic\io\file\CommonDataFileStrings::getInstance_0()->ENCRYPTED_EXTENSION;
        return $this;
    }
    public static function getInstance_0() {
        return self::$instance;
    }
    public function jinit_CategoryData_0() {
        $this->jinit_Object_0();
        $this->initFields_CategoryData();
        return $this;
    }
}

\org\allbinary\business\category\CategoryData::jclinit();

