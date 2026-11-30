<?php
// Generated Code Do Not Modify
namespace org\allbinary\layer;

class AllBinaryLayerCircularPool extends \org\allbinary\logic\util\cache\BaseCircularPool {
    public static $jci_AllBinaryLayerCircularPool = false;

    public static function jclinit() {
        if (self::$jci_AllBinaryLayerCircularPool) {
            return;
        }
        self::$jci_AllBinaryLayerCircularPool = true;
    }

    public function initFields_AllBinaryLayerCircularPool() {
        return $this;
    }
    public function jinit_AllBinaryLayerCircularPool_0() {
        $this->jinit_BaseCircularPool_0();
        $this->initFields_AllBinaryLayerCircularPool();
        return $this;
    }
    public function initAllBinaryLayerCircularPool_2($allbinaryLayerFactoryInterface, $total) {
        $this->circularIndexUtil = \org\allbinary\util\CircularIndexUtil::createInstance_1($total);
        $this->OBJECT_ARRAY = \JR::newArray($total, null);
        $localIndex = 0;
        for (; ($localIndex < $total); $localIndex = \JR::i32($localIndex + 1)) {
            $this->OBJECT_ARRAY[$localIndex] = $allbinaryLayerFactoryInterface->getInstance_0();
        }
    }
}

\org\allbinary\layer\AllBinaryLayerCircularPool::jclinit();

