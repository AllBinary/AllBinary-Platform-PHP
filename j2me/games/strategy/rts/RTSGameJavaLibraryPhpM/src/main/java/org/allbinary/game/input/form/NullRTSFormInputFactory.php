<?php
// Generated Code Do Not Modify
namespace org\allbinary\game\input\form;

class NullRTSFormInputFactory extends \java\lang\Object_ {
    public static $jci_NullRTSFormInputFactory = false;
    public static $SINGLETON = null;

    public static function jclinit() {
        if (self::$jci_NullRTSFormInputFactory) {
            return;
        }
        self::$jci_NullRTSFormInputFactory = true;
        self::$SINGLETON = (new \org\allbinary\game\input\form\RTSFormInput())->jinit_RTSFormInput_1(\org\allbinary\game\identification\BasicGroupFactory::getInstance_0()->NONE_ARRAY);
    }

    public function initFields_NullRTSFormInputFactory() {
        return $this;
    }

    public function jinit_NullRTSFormInputFactory_0() {
        $this->jinit_Object_0();
        $this->initFields_NullRTSFormInputFactory();
        return $this;
    }
    public static function getInstance_0() {
        return self::$SINGLETON;
    }
}

\org\allbinary\game\input\form\NullRTSFormInputFactory::jclinit();

