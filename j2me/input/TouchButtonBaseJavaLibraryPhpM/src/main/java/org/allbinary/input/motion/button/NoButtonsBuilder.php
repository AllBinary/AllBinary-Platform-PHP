<?php
// Generated Code Do Not Modify
namespace org\allbinary\input\motion\button;

class NoButtonsBuilder extends \org\allbinary\input\motion\button\BaseTouchInput {
    public $logUtil = null;
    public static $jci_NoButtonsBuilder = false;

    public static function jclinit() {
        if (self::$jci_NoButtonsBuilder) {
            return;
        }
        self::$jci_NoButtonsBuilder = true;
    }

    public function initFields_NoButtonsBuilder() {
        $this->logUtil = \org\allbinary\logic\communication\log\LogUtil::getInstance_0();
        return $this;
    }

    public function jinit_NoButtonsBuilder_0() {
        $this->jinit_BaseTouchInput_0();
        $this->initFields_NoButtonsBuilder();
        return $this;
    }
    public function getList_0() {
        try {
            $this->logUtil->putF_3($this->commonStrings->START, $this, $this->commonStrings->CONSTRUCTOR);
            $list = \org\allbinary\util\BasicArrayListUtil::getInstance_0()->getImmutableInstance_0();
            return $list;
        } catch (\Throwable $jxN67850) {
            $jcN67850 = \JR::caught($jxN67850);
            if (($jcN67850 instanceof \java\lang\Exception)) {
                $e = $jcN67850;
            $this->logUtil->put_4($this->commonStrings->EXCEPTION, $this, $this->commonStrings->GET_LIST, $e);
            return \org\allbinary\util\BasicArrayListUtil::getInstance_0()->getImmutableInstance_0();
            } else {
                throw $jxN67850;
            }
        }
    }
}

\org\allbinary\input\motion\button\NoButtonsBuilder::jclinit();

