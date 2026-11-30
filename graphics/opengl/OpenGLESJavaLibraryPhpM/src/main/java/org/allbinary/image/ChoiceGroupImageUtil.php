<?php
// Generated Code Do Not Modify
namespace org\allbinary\image;

class ChoiceGroupImageUtil extends \java\lang\Object_ {
    public static $jci_ChoiceGroupImageUtil = false;
    public static $instance = null;

    public static function jclinit() {
        if (self::$jci_ChoiceGroupImageUtil) {
            return;
        }
        self::$jci_ChoiceGroupImageUtil = true;
        self::$instance = (new \org\allbinary\image\ChoiceGroupImageUtil())->jinit_ChoiceGroupImageUtil_0();
    }

    public function initFields_ChoiceGroupImageUtil() {
        return $this;
    }

    public function jinit_ChoiceGroupImageUtil_0() {
        $this->jinit_Object_0();
        $this->initFields_ChoiceGroupImageUtil();
        return $this;
    }
    public static function getInstance_0() {
        return self::$instance;
    }
    public function init_0() {
        $features = \org\allbinary\game\configuration\feature\Features::getInstance_0();
        $choiceGroupFactory = \javax\microedition\lcdui\ChoiceGroupImageFactory::getInstance_0();
        $imageArray = $choiceGroupFactory->getImageArray_0();
        if ($features->isDefault_1(\org\allbinary\graphics\opengles\OpenGLFeatureFactory::getInstance_0()->OPENGL)) {
            $preResourceImageUtil = \org\allbinary\image\PreResourceImageUtil::getInstance_0();
            $size = \count($imageArray);
            $index = 0;
            for (; ($index < $size); $index = \JR::i32($index + 1)) {
                $imageArray[$index] = $preResourceImageUtil->encapsulate_1($imageArray[$index]);
            }
            $choiceGroupFactory->init_1($imageArray);
        }
    }
    public function update_1_GL($gl) {
        $features = \org\allbinary\game\configuration\feature\Features::getInstance_0();
        $choiceGroupFactory = \javax\microedition\lcdui\ChoiceGroupImageFactory::getInstance_0();
        $imageArray = $choiceGroupFactory->getImageArray_0();
        if ($features->isDefault_1(\org\allbinary\graphics\opengles\OpenGLFeatureFactory::getInstance_0()->OPENGL)) {
            $preResourceImageUtil = \org\allbinary\image\PreResourceImageUtil::getInstance_0();
            $size = \count($imageArray);
            $index = 0;
            for (; ($index < $size); $index = \JR::i32($index + 1)) {
                $preResourceImageUtil->updateGL_2($gl, $imageArray[$index]);
            }
        }
        $choiceGroupFactory->init_1($imageArray);
    }
    public function update_1_Graphics($graphics) {
        $features = \org\allbinary\game\configuration\feature\Features::getInstance_0();
        $choiceGroupFactory = \javax\microedition\lcdui\ChoiceGroupImageFactory::getInstance_0();
        $imageArray = $choiceGroupFactory->getImageArray_0();
        if ($features->isDefault_1(\org\allbinary\graphics\opengles\OpenGLFeatureFactory::getInstance_0()->OPENGL)) {
            $preResourceImageUtil = \org\allbinary\image\PreResourceImageUtil::getInstance_0();
            $size = \count($imageArray);
            $index = 0;
            for (; ($index < $size); $index = \JR::i32($index + 1)) {
                $preResourceImageUtil->update_2($graphics, $imageArray[$index]);
            }
        }
        $choiceGroupFactory->init_1($imageArray);
    }
    public function update_1($a1) {
        if (\JR::isA($a1, 'Graphics')) {
            return $this->update_1_Graphics($a1);
        }
        return $this->update_1_GL($a1);
    }
}

\org\allbinary\image\ChoiceGroupImageUtil::jclinit();

