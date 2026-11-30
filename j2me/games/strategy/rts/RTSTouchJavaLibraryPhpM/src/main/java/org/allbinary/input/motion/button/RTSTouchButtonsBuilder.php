<?php
// Generated Code Do Not Modify
namespace org\allbinary\input\motion\button;

class RTSTouchButtonsBuilder extends \org\allbinary\input\motion\button\BaseTouchInput {
    public $logUtil = null;
    public static $jci_RTSTouchButtonsBuilder = false;

    public static function jclinit() {
        if (self::$jci_RTSTouchButtonsBuilder) {
            return;
        }
        self::$jci_RTSTouchButtonsBuilder = true;
    }

    public function initFields_RTSTouchButtonsBuilder() {
        $this->logUtil = \org\allbinary\logic\communication\log\LogUtil::getInstance_0();
        return $this;
    }

    public function jinit_RTSTouchButtonsBuilder_0() {
        $this->jinit_BaseTouchInput_0();
        $this->initFields_RTSTouchButtonsBuilder();
        return $this;
    }
    public function getList_0() {
        try {
            $this->logUtil->putF_3($this->commonStrings->START, $this, $this->commonStrings->CONSTRUCTOR);
            $list = (new \org\allbinary\util\BasicArrayListD())->jinit_BasicArrayListD_0();
            $list->addAllList_1((new \org\allbinary\input\motion\button\BasicTouchButtonsBuilder())->jinit_BasicTouchButtonsBuilder_0()->getList_0());
            $list->addAllList_1((new \org\allbinary\input\motion\button\BuildingScrollTouchButtonsBuilder())->jinit_BuildingScrollTouchButtonsBuilder_0()->getList_0());
            $list->addAllList_1((new \org\allbinary\input\motion\button\UpgradeDowngradeTouchButtonsBuilder())->jinit_UpgradeDowngradeTouchButtonsBuilder_0()->getList_0());
            return $list;
        } catch (\Throwable $jxN67947) {
            $jcN67947 = \JR::caught($jxN67947);
            if (($jcN67947 instanceof \java\lang\Exception)) {
                $e = $jcN67947;
            $this->logUtil->put_4($this->commonStrings->EXCEPTION, $this, $this->commonStrings->CONSTRUCTOR, $e);
            return \org\allbinary\util\BasicArrayListUtil::getInstance_0()->getImmutableInstance_0();
            } else {
                throw $jxN67947;
            }
        }
    }
}

\org\allbinary\input\motion\button\RTSTouchButtonsBuilder::jclinit();

