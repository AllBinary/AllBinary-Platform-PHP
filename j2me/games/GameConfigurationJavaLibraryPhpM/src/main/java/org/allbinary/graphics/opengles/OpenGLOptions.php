<?php
// Generated Code Do Not Modify
namespace org\allbinary\graphics\opengles;

class OpenGLOptions extends \java\lang\Object_ {
    public static $jci_OpenGLOptions = false;

    public static function jclinit() {
        if (self::$jci_OpenGLOptions) {
            return;
        }
        self::$jci_OpenGLOptions = true;
    }

    public function initFields_OpenGLOptions() {
        return $this;
    }

    public function jinit_OpenGLOptions_0() {
        $this->jinit_Object_0();
        $this->initFields_OpenGLOptions();
        return $this;
    }
    public function init_0() {
        $openGLFeatureFactory = \org\allbinary\graphics\opengles\OpenGLFeatureFactory::getInstance_0();
        if (\org\allbinary\game\configuration\feature\Features::getInstance_0()->isFeature_1($openGLFeatureFactory->OPENGL_OPTIONS)) {
            $openGLMultipleList = (new \org\allbinary\util\BasicArrayListD())->jinit_BasicArrayListD_0();
            $openGLMultipleList->add_1($openGLFeatureFactory->OPENGL);
            \org\allbinary\game\configuration\feature\GameFeatureChoiceGroups::getMultipleInstance_0()->add_2('OpenGL (Complete Restart)', $openGLMultipleList);
            $openGLVersionSelectorMultipleList = (new \org\allbinary\util\BasicArrayListD())->jinit_BasicArrayListD_0();
            $openGLVersionSelectorMultipleList->add_1($openGLFeatureFactory->OPENGL_AUTO_SELECT);
            $openGLVersionSelectorMultipleList->add_1($openGLFeatureFactory->OPENGL_MINIMUM);
            \org\allbinary\game\configuration\feature\GameFeatureChoiceGroups::getExclusiveInstance_0()->add_2('OpenGL Version Selector', $openGLVersionSelectorMultipleList);
            $openGLImageColorMultipleList = (new \org\allbinary\util\BasicArrayListD())->jinit_BasicArrayListD_0();
            $openGLImageColorMultipleList->add_1($openGLFeatureFactory->IMAGE_COLOR_DEPTH_4444);
            $openGLImageColorMultipleList->add_1($openGLFeatureFactory->IMAGE_COLOR_DEPTH_8888);
            \org\allbinary\game\configuration\feature\GameFeatureChoiceGroups::getExclusiveInstance_0()->add_2('OpenGL Image Color RGBA', $openGLImageColorMultipleList);
        }
    }
}

\org\allbinary\graphics\opengles\OpenGLOptions::jclinit();

