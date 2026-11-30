<?php
// Generated Code Do Not Modify
namespace org\allbinary\input\motion\button;

class TouchScreenFactory extends \java\lang\Object_ {
    public $logUtil = null;
    public $touch = false;
    public $multiTouch = false;
    public $multiTouchDistinct = false;
    public $touchScreenType = null;
    public static $jci_TouchScreenFactory = false;
    public static $SINGLETON = null;

    public static function jclinit() {
        if (self::$jci_TouchScreenFactory) {
            return;
        }
        self::$jci_TouchScreenFactory = true;
        self::$SINGLETON = (new \org\allbinary\input\motion\button\TouchScreenFactory())->jinit_TouchScreenFactory_0();
    }

    public function initFields_TouchScreenFactory() {
        $this->logUtil = \org\allbinary\logic\communication\log\LogUtil::getInstance_0();
        $this->touchScreenType = \org\allbinary\input\motion\button\TouchScreenTypesFactory::getInstance_0()->NOTOUCH;
        return $this;
    }
    public function jinit_TouchScreenFactory_0() {
        $this->jinit_Object_0();
        $this->initFields_TouchScreenFactory();
        try {
            $this->setTouch_1(true);
            $this->setMultiTouch_1(false);
        } catch (\Throwable $jxN67753) {
            $jcN67753 = \JR::caught($jxN67753);
            if (($jcN67753 instanceof \java\lang\Exception)) {
                $e = $jcN67753;
            $commonStrings = \org\allbinary\string\CommonStrings::getInstance_0();
            $this->logUtil->put_4($commonStrings->EXCEPTION, self::$SINGLETON, $commonStrings->GET_INSTANCE, $e);
            } else {
                throw $jxN67753;
            }
        }
        return $this;
    }
    public static function getInstance_0() {
        return self::$SINGLETON;
    }
    public function setMultiTouch_1($multiTouch) {
        $this->multiTouch = $multiTouch;
    }
    public function isMultiTouch_0() {
        return $this->multiTouch;
    }
    public function setTouch_1($touch) {
        $this->touch = $touch;
    }
    public function isTouch_0() {
        return $this->touch;
    }
    public function setMultiTouchDistinct_1($multiTouchDistinct) {
        $this->multiTouchDistinct = $multiTouchDistinct;
    }
    public function isMultiTouchDistinct_0() {
        return $this->multiTouchDistinct;
    }
    public function setTouchScreenType_1($touchScreenType) {
        $this->touchScreenType = $touchScreenType;
    }
    public function getTouchScreenType_0() {
        return $this->touchScreenType;
    }
    public function toString_0() {
        $stringBuffer = (new \org\allbinary\logic\string\StringMaker())->jinit_StringMaker_0();
        $stringBuffer->append_1('TouchScreen: ');
        $stringBuffer->appendboolean_1($this->isTouch_0());
        $stringBuffer->append_1(' MultiTouch: ');
        $stringBuffer->appendboolean_1($this->isMultiTouch_0());
        $stringBuffer->append_1(' Distinct MultiTouch: ');
        $stringBuffer->appendboolean_1($this->isMultiTouchDistinct_0());
        $stringBuffer->append_1(' TouchScreenType: ');
        $stringBuffer->append_1(\org\allbinary\logic\string\StringUtil::getInstance_0()->toString_1($this->getTouchScreenType_0()));
        return $stringBuffer->toString_0();
    }
}

\org\allbinary\input\motion\button\TouchScreenFactory::jclinit();

