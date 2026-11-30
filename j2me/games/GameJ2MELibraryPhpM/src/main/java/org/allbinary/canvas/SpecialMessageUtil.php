<?php
// Generated Code Do Not Modify
namespace org\allbinary\canvas;

class SpecialMessageUtil extends \java\lang\Object_ {
    public static $jci_SpecialMessageUtil = false;
    public static $SINGLETON = null;

    public static function jclinit() {
        if (self::$jci_SpecialMessageUtil) {
            return;
        }
        self::$jci_SpecialMessageUtil = true;
        self::$SINGLETON = (new \org\allbinary\canvas\SpecialMessageUtil())->jinit_SpecialMessageUtil_0();
    }

    public function initFields_SpecialMessageUtil() {
        return $this;
    }

    public function jinit_SpecialMessageUtil_0() {
        $this->jinit_Object_0();
        $this->initFields_SpecialMessageUtil();
        return $this;
    }
    public static function getInstance_0() {
        return self::$SINGLETON;
    }
    public function get_0() {
        $stringBuffer = (new \org\allbinary\logic\string\StringMaker())->jinit_StringMaker_0();
        $stringBuffer->append_1(\org\allbinary\system\Memory::getInfo_0());
        $stringBuffer->append_1(\org\allbinary\string\CommonSeps::getInstance_0()->SPACE);
        $stringBuffer->append_1(\org\allbinary\canvas\GameStatisticsFactory::getInstance_0()->toString_0());
        $stringBuffer->append_1(\org\allbinary\string\CommonSeps::getInstance_0()->SPACE);
        $stringBuffer->append_1(' Option: ');
        if (\org\allbinary\game\configuration\feature\Features::getInstance_0()->isDefault_1(\org\allbinary\graphics\opengles\OpenGLFeatureFactory::getInstance_0()->OPENGL_AUTO_SELECT)) {
            $stringBuffer->append_1(\org\allbinary\graphics\opengles\OpenGLFeatureFactory::getInstance_0()->OPENGL_AUTO_SELECT->getName_0());
        } else {
            $stringBuffer->append_1(\org\allbinary\graphics\opengles\OpenGLFeatureFactory::getInstance_0()->OPENGL_MINIMUM->getName_0());
        }
        return $stringBuffer->toString_0();
    }
}

\org\allbinary\canvas\SpecialMessageUtil::jclinit();

