<?php
// Generated Code Do Not Modify
namespace views\generic\inventory;

class InventorySearchLoopInfo extends \java\lang\Object_ {
    public $lastPage = 0;
    public $currentPage = 0;
    public $numberOfResultsOnCurrentPage = 0;
    public $numberOfResults = 0;
    public $CURRENT = null;
    public $NUM = null;
    public $LAST = null;
    public static $jci_InventorySearchLoopInfo = false;

    public static function jclinit() {
        if (self::$jci_InventorySearchLoopInfo) {
            return;
        }
        self::$jci_InventorySearchLoopInfo = true;
    }

    public function initFields_InventorySearchLoopInfo() {
        $this->lastPage = -1;
        $this->currentPage = -1;
        $this->numberOfResultsOnCurrentPage = 0;
        $this->numberOfResults = 0;
        $this->CURRENT = 'current: ';
        $this->NUM = ' num: ';
        $this->LAST = ' last: ';
        return $this;
    }

    public function jinit_InventorySearchLoopInfo_0() {
        $this->jinit_Object_0();
        $this->initFields_InventorySearchLoopInfo();
        return $this;
    }
    public function toString_0() {
        $stringBuffer = (new \org\allbinary\logic\string\StringMaker())->jinit_StringMaker_0();
        $stringBuffer->append_1($this->CURRENT);
        $stringBuffer->appendint_1($this->currentPage);
        $stringBuffer->append_1($this->NUM);
        $stringBuffer->appendint_1($this->numberOfResults);
        $stringBuffer->append_1($this->LAST);
        $stringBuffer->appendint_1($this->lastPage);
        return $stringBuffer->toString_0();
    }
}

\views\generic\inventory\InventorySearchLoopInfo::jclinit();

