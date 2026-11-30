<?php
// Generated Code Do Not Modify
namespace org\allbinary\input\motion\button;

class BasicTouchButtonsBuilder extends \org\allbinary\input\motion\button\BaseTouchInput {
    public $logUtil = null;
    public static $jci_BasicTouchButtonsBuilder = false;
    public static $SINGLETON = null;

    public static function jclinit() {
        if (self::$jci_BasicTouchButtonsBuilder) {
            return;
        }
        self::$jci_BasicTouchButtonsBuilder = true;
        self::$SINGLETON = (new \org\allbinary\input\motion\button\BasicTouchButtonsBuilder())->jinit_BasicTouchButtonsBuilder_0();
    }

    public function initFields_BasicTouchButtonsBuilder() {
        $this->logUtil = \org\allbinary\logic\communication\log\LogUtil::getInstance_0();
        return $this;
    }

    public function jinit_BasicTouchButtonsBuilder_0() {
        $this->jinit_BaseTouchInput_0();
        $this->initFields_BasicTouchButtonsBuilder();
        return $this;
    }
    public static function getInstance_0() {
        return self::$SINGLETON;
    }
    public function getList_0() {
        try {
            $this->logUtil->putF_3($this->commonStrings->START, $this, $this->commonStrings->GET_LIST);
            $list = (new \org\allbinary\util\BasicArrayListD())->jinit_BasicArrayListD_0();
            return $list;
        } catch (\Throwable $jxN68042) {
            $jcN68042 = \JR::caught($jxN68042);
            if (($jcN68042 instanceof \java\lang\Exception)) {
                $e = $jcN68042;
            $this->logUtil->put_4($this->commonStrings->EXCEPTION, $this, $this->commonStrings->GET_LIST, $e);
            return \org\allbinary\util\BasicArrayListUtil::getInstance_0()->getImmutableInstance_0();
            } else {
                throw $jxN68042;
            }
        }
    }
}

\org\allbinary\input\motion\button\BasicTouchButtonsBuilder::jclinit();

