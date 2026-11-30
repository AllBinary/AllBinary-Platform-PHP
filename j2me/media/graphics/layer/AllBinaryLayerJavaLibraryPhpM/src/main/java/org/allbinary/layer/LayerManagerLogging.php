<?php
// Generated Code Do Not Modify
namespace org\allbinary\layer;

class LayerManagerLogging extends \org\allbinary\layer\LayerManagerLoggingBase {
    public $logUtil = null;
    public $stringBuilder = null;
    public $APPEND = null;
    public $APPEND_ = null;
    public $_AT_ = null;
    public $ATTEMPT_REMOVE_ = null;
    public $REMOVE_ = null;
    public $REMOVE = null;
    public $DID_NOT_REMOVE = null;
    public $CLEAR = null;
    public static $jci_LayerManagerLogging = false;
    public static $instance = null;
    public static $removeFailed = false;

    public static function jclinit() {
        if (self::$jci_LayerManagerLogging) {
            return;
        }
        self::$jci_LayerManagerLogging = true;
        self::$instance = (new \org\allbinary\layer\LayerManagerLogging())->jinit_LayerManagerLogging_0();
    }

    public function initFields_LayerManagerLogging() {
        $this->logUtil = \org\allbinary\logic\communication\log\LogUtil::getInstance_0();
        $this->stringBuilder = (new \org\allbinary\logic\string\StringMaker())->jinit_StringMaker_0();
        $this->APPEND = 'append';
        $this->APPEND_ = ' append: ';
        $this->_AT_ = ' at: ';
        $this->ATTEMPT_REMOVE_ = ' Remove Attempt: ';
        $this->REMOVE_ = ' Remove: ';
        $this->REMOVE = 'remove';
        $this->DID_NOT_REMOVE = ' Did not remove: ';
        $this->CLEAR = ' Clear List';
        return $this;
    }

    public function jinit_LayerManagerLogging_0() {
        $this->jinit_LayerManagerLoggingBase_0();
        $this->initFields_LayerManagerLogging();
        return $this;
    }
    public static function getInstance_0() {
        return self::$instance;
    }
    public function append_1($layerInterface) {
        $this->stringBuilder->delete_2(0, $this->stringBuilder->length_0());
        $this->logUtil->putF_3($this->stringBuilder->appendint_1(\org\allbinary\TsUtil::getInstance_0()->hashCode_1($this))->append_1($this->APPEND_)->append_1($layerInterface->getName_0())->toString_0(), $this, $this->APPEND);
    }
    public function appendAt_2($layerInterface, $index) {
        $this->stringBuilder->delete_2(0, $this->stringBuilder->length_0());
        $this->logUtil->putF_3($this->stringBuilder->appendint_1(\org\allbinary\TsUtil::getInstance_0()->hashCode_1($this))->append_1($this->APPEND_)->append_1($layerInterface->getName_0())->append_1($this->_AT_)->appendint_1($index)->toString_0(), $this, $this->APPEND);
    }
    public function remove_1($layerInterface) {
        if (($layerInterface === null)) {
            $this->stringBuilder->delete_2(0, $this->stringBuilder->length_0());
            $this->logUtil->putF_3($this->stringBuilder->appendint_1(\org\allbinary\TsUtil::getInstance_0()->hashCode_1($this))->append_1($this->ATTEMPT_REMOVE_)->append_1(\org\allbinary\logic\string\StringUtil::getInstance_0()->toString_1($layerInterface))->toString_0(), $this, $this->REMOVE);
        } else {
            $this->stringBuilder->delete_2(0, $this->stringBuilder->length_0());
            $this->logUtil->putF_3($this->stringBuilder->appendint_1(\org\allbinary\TsUtil::getInstance_0()->hashCode_1($this))->append_1($this->ATTEMPT_REMOVE_)->append_1($layerInterface->getName_0())->toString_0(), $this, $this->REMOVE);
        }
    }
    public function removeResult_3($layerManager, $layerInterface, $result) {
        if (($layerInterface === null)) {
            $this->stringBuilder->delete_2(0, $this->stringBuilder->length_0());
            $this->logUtil->putF_3($this->stringBuilder->appendint_1(\org\allbinary\TsUtil::getInstance_0()->hashCode_1($this))->append_1($this->REMOVE_)->append_1(\org\allbinary\logic\string\StringUtil::getInstance_0()->toString_1($layerInterface))->toString_0(), $this, $this->REMOVE);
        } else if ($result) {
            if (self::$removeFailed) {
                $this->stringBuilder->delete_2(0, $this->stringBuilder->length_0());
                $this->logUtil->putF_3($this->stringBuilder->appendint_1(\org\allbinary\TsUtil::getInstance_0()->hashCode_1($this))->append_1($this->REMOVE_)->append_1($layerInterface->getName_0())->toString_0(), $this, $this->REMOVE);
            }
        } else {
            $this->stringBuilder->delete_2(0, $this->stringBuilder->length_0());
            $this->logUtil->putF_3($this->stringBuilder->appendint_1(\org\allbinary\TsUtil::getInstance_0()->hashCode_1($this))->append_1($this->DID_NOT_REMOVE)->append_1($layerInterface->getName_0())->toString_0(), $this, $this->REMOVE);
            self::$removeFailed = true;
        }
    }
    public function log_1($layerManager) {
        $this->stringBuilder->delete_2(0, $this->stringBuilder->length_0());
        $size = $layerManager->getSize_0();
        $commonSeps = \org\allbinary\string\CommonSeps::getInstance_0();
        $this->stringBuilder->append_1(\java\lang\Integer::toHexString_1(\org\allbinary\TsUtil::getInstance_0()->hashCode_1($layerManager)))->append_1($commonSeps->COLON_SEP);
        $this->stringBuilder->appendint_1($size)->append_1($commonSeps->COLON_SEP);
        $allBinaryLayer = null;
        $index = 0;
        for (; ($index < $size); $index = \JR::i32($index + 1)) {
            $allBinaryLayer = ($layerManager->getLayerAt_1($index));
            $this->stringBuilder->append_1($allBinaryLayer->getName_0())->append_1($commonSeps->COMMA);
        }
        $this->logUtil->putF_3($this->stringBuilder->toString_0(), $this, $this->REMOVE);
    }
    public function clear_0() {
        $this->stringBuilder->delete_2(0, $this->stringBuilder->length_0());
        $this->logUtil->putF_3($this->stringBuilder->appendint_1(\org\allbinary\TsUtil::getInstance_0()->hashCode_1($this))->append_1($this->CLEAR)->toString_0(), $this, $this->CLEAR);
    }
}

\org\allbinary\layer\LayerManagerLogging::jclinit();

