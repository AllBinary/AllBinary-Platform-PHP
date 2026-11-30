<?php
// Generated Code Do Not Modify
namespace views\generic\inventory;

class InventoryColumnUtil extends \java\lang\Object_ {
    public $logUtil = null;
    public $basicItemData = null;
    public static $jci_InventoryColumnUtil = false;
    public static $instance = null;

    public static function jclinit() {
        if (self::$jci_InventoryColumnUtil) {
            return;
        }
        self::$jci_InventoryColumnUtil = true;
        self::$instance = (new \views\generic\inventory\InventoryColumnUtil())->jinit_InventoryColumnUtil_0();
    }

    public function initFields_InventoryColumnUtil() {
        $this->logUtil = \org\allbinary\logic\communication\log\LogUtil::getInstance_0();
        $this->basicItemData = \org\allbinary\business\user\commerce\inventory\item\BasicItemData::getInstance_0();
        return $this;
    }

    public function jinit_InventoryColumnUtil_0() {
        $this->jinit_Object_0();
        $this->initFields_InventoryColumnUtil();
        return $this;
    }
    public static function getInstance_0() {
        return self::$instance;
    }
    public function getColumnWhereLike_3($inventoryEntity, $category, $column) {
        $this->logUtil->putF_3(('Start Category: ' . \JR::s($category)), $this, 'getKeywords');
        $keywords = (new \org\allbinary\util\BasicArrayListD())->jinit_BasicArrayListD_0();
        $vectorOfHashMaps = $inventoryEntity->getAllRows_0();
        $size = $vectorOfHashMaps->size_0();
        $index = 0;
        for (; ($index < $size); $index = \JR::i32($index + 1)) {
            $hashMap = $vectorOfHashMaps->get_1($index);
            $categoryName = $hashMap->get_1($this->basicItemData->CATEGORY);
            if (((!\org\allbinary\logic\string\StringValidationUtil::getInstance_0()->isEmpty_1($categoryName)) && \JS::startsWith_1($categoryName, $category))) {
                $keywords->add_1($hashMap->get_1($column));
            }
        }
        return $keywords;
    }
}

\views\generic\inventory\InventoryColumnUtil::jclinit();

