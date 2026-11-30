<?php
// Generated Code Do Not Modify
namespace org\allbinary\game\layer\resources;

class GameGraphicsResourceUtil extends \java\lang\Object_ {
    public $logUtil = null;
    public $SPRITE = null;
    public $QUARTER = null;
    public $name = null;
    public static $jci_GameGraphicsResourceUtil = false;
    public static $instance = null;

    public static function jclinit() {
        if (self::$jci_GameGraphicsResourceUtil) {
            return;
        }
        self::$jci_GameGraphicsResourceUtil = true;
        self::$instance = \org\allbinary\logic\NullUtil::getInstance_0()->NULL_OBJECT;
    }

    public function initFields_GameGraphicsResourceUtil() {
        $this->logUtil = \org\allbinary\logic\communication\log\LogUtil::getInstance_0();
        $this->SPRITE = '_sprite';
        $this->QUARTER = '_quarter';
        $this->name = \org\allbinary\logic\string\StringUtil::getInstance_0()->EMPTY_STRING;
        return $this;
    }
    public static function getInstance_0() {
        if ((\JR::same(self::$instance, \org\allbinary\logic\NullUtil::getInstance_0()->NULL_OBJECT))) {
            self::$instance = (new \org\allbinary\game\layer\resources\GameGraphicsResourceUtil())->jinit_GameGraphicsResourceUtil_0();
        }
        return self::$instance;
    }
    public function jinit_GameGraphicsResourceUtil_0() {
        $this->jinit_Object_0();
        $this->initFields_GameGraphicsResourceUtil();
        try {
            $this->name = $this->getString_0();
        } catch (\Throwable $jxN69073) {
            $jcN69073 = \JR::caught($jxN69073);
            if (($jcN69073 instanceof \java\lang\Exception)) {
                $e = $jcN69073;
            $commonStrings = \org\allbinary\string\CommonStrings::getInstance_0();
            $this->logUtil->put_4($commonStrings->EXCEPTION, $this, $commonStrings->CONSTRUCTOR, $e);
            } else {
                throw $jxN69073;
            }
        }
        return $this;
    }
    public function getString_0() {
        $graphicsFeatureFactory = \org\allbinary\game\configuration\feature\GraphicsFeatureFactory::getInstance_0();
        $graphicsFeature = $graphicsFeatureFactory->NONE;
        $features = \org\allbinary\game\configuration\feature\Features::getInstance_0();
        if ($features->isFeature_1($graphicsFeatureFactory->IMAGE_TO_ARRAY_GRAPHICS)) {
            $graphicsFeature = $graphicsFeatureFactory->IMAGE_TO_ARRAY_GRAPHICS;
        } else if ($features->isFeature_1($graphicsFeatureFactory->SPRITE_FULL_GRAPHICS)) {
            $graphicsFeature = $graphicsFeatureFactory->SPRITE_FULL_GRAPHICS;
        } else if ($features->isFeature_1($graphicsFeatureFactory->SPRITE_QUARTER_ROTATION_GRAPHICS)) {
            $graphicsFeature = $graphicsFeatureFactory->SPRITE_QUARTER_ROTATION_GRAPHICS;
        } else if ($features->isFeature_1($graphicsFeatureFactory->IMAGE_ROTATION_ON_THE_FLY)) {
            $graphicsFeature = $graphicsFeatureFactory->IMAGE_ROTATION_ON_THE_FLY;
        }
        return $this->getStringForFeature_1($graphicsFeature);
    }
    public function getStringForFeature_1($graphicsFeature) {
        $stringBuffer = (new \org\allbinary\logic\string\StringMaker())->jinit_StringMaker_0();
        $graphicsFeatureFactory = \org\allbinary\game\configuration\feature\GraphicsFeatureFactory::getInstance_0();
        $stringBuffer->delete_2(0, $stringBuffer->length_0());
        $features = \org\allbinary\game\configuration\feature\Features::getInstance_0();
        if ($features->isFeature_1($graphicsFeatureFactory->VECTOR_GRAPHICS)) {
        } else if ($features->isFeature_1($graphicsFeatureFactory->IMAGE_GRAPHICS)) {
            if (((\JR::same($graphicsFeature, $graphicsFeatureFactory->IMAGE_TO_ARRAY_GRAPHICS)) || (\JR::same($graphicsFeature, $graphicsFeatureFactory->IMAGE_ROTATION_ON_THE_FLY)))) {
            } else if ((\JR::same($graphicsFeature, $graphicsFeatureFactory->SPRITE_FULL_GRAPHICS))) {
                $stringBuffer->append_1($this->SPRITE);
            } else if ((\JR::same($graphicsFeature, $graphicsFeatureFactory->SPRITE_QUARTER_ROTATION_GRAPHICS))) {
                $stringBuffer->append_1($this->QUARTER);
                $stringBuffer->append_1($this->SPRITE);
            } else {
                throw \JR::t((new \java\lang\Exception())->jinit_Exception_1('None/Unknown Sub Image Resource Type Specified'));
            }
        } else if (\org\allbinary\graphics\opengles\OpenGLFeatureUtil::getInstance_0()->isAnyThreed_0()) {
            $stringBuffer->append_1(\org\allbinary\graphics\displayable\CanvasStrings::getInstance_0()->OBJ_MODEL);
        } else {
            throw \JR::t((new \java\lang\Exception())->jinit_Exception_1('None/Unknown Main Image Resource Type Specified'));
        }
        return $stringBuffer->toString_0();
    }
    public function getName_0() {
        return $this->name;
    }
}

\org\allbinary\game\layer\resources\GameGraphicsResourceUtil::jclinit();

