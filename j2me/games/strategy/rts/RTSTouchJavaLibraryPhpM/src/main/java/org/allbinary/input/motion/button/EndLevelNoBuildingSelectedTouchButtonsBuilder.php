<?php
// Generated Code Do Not Modify
namespace org\allbinary\input\motion\button;

class EndLevelNoBuildingSelectedTouchButtonsBuilder extends \org\allbinary\input\motion\button\TouchButtonsListBuilder {
    public $logUtil = null;
    public static $jci_EndLevelNoBuildingSelectedTouchButtonsBuilder = false;

    public static function jclinit() {
        if (self::$jci_EndLevelNoBuildingSelectedTouchButtonsBuilder) {
            return;
        }
        self::$jci_EndLevelNoBuildingSelectedTouchButtonsBuilder = true;
    }

    public function initFields_EndLevelNoBuildingSelectedTouchButtonsBuilder() {
        $this->logUtil = \org\allbinary\logic\communication\log\LogUtil::getInstance_0();
        return $this;
    }

    public function jinit_EndLevelNoBuildingSelectedTouchButtonsBuilder_0() {
        $this->jinit_TouchButtonsListBuilder_0();
        $this->initFields_EndLevelNoBuildingSelectedTouchButtonsBuilder();
        return $this;
    }
    public function getList_0() {
        try {
            $this->logUtil->putF_3($this->commonStrings->START, $this, $this->commonStrings->CONSTRUCTOR);
            $list = (new \org\allbinary\util\BasicArrayListD())->jinit_BasicArrayListD_0();
            $list->addAllList_1((new \org\allbinary\input\motion\button\BasicTouchButtonsBuilder())->jinit_BasicTouchButtonsBuilder_0()->getList_0());
            $list->addAllList_1((new \org\allbinary\input\motion\button\BuildingScrollTouchButtonsBuilder())->jinit_BuildingScrollTouchButtonsBuilder_0()->getList_0());
            $this->addList_1($list);
            return $list;
        } catch (\Throwable $jxN67953) {
            $jcN67953 = \JR::caught($jxN67953);
            if (($jcN67953 instanceof \java\lang\Exception)) {
                $e = $jcN67953;
            $this->logUtil->put_4($this->commonStrings->EXCEPTION, $this, $this->commonStrings->CONSTRUCTOR, $e);
            return \org\allbinary\util\BasicArrayListUtil::getInstance_0()->getImmutableInstance_0();
            } else {
                throw $jxN67953;
            }
        }
    }
}

\org\allbinary\input\motion\button\EndLevelNoBuildingSelectedTouchButtonsBuilder::jclinit();

