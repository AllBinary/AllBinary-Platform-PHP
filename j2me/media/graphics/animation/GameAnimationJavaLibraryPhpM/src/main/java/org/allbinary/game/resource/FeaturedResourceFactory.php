<?php
// Generated Code Do Not Modify
namespace org\allbinary\game\resource;

class FeaturedResourceFactory extends \java\lang\Object_ {
    public $logUtil = null;
    public $list = null;
    public $commonStrings = null;
    public $ANIMATION_FEATURES = null;
    public $IMAGE_LABEL = null;
    public $IMAGE_GRAPHICS_ARRAY = null;
    public $IMAGE_GRAPHICS_ROTATION = null;
    public $SPRITE_QUARTER = null;
    public $SPRITE_FULL = null;
    public $IS_LOADING_LEVEL_LABEL = null;
    public $IS_FEATURE = null;
    public $GAME_FEATURE_CONTROLLED = null;
    public static $jci_FeaturedResourceFactory = false;

    public static function jclinit() {
        if (self::$jci_FeaturedResourceFactory) {
            return;
        }
        self::$jci_FeaturedResourceFactory = true;
    }

    public function initFields_FeaturedResourceFactory() {
        $this->logUtil = \org\allbinary\logic\communication\log\LogUtil::getInstance_0();
        $this->list = (new \org\allbinary\util\BasicArrayListD())->jinit_BasicArrayListD_0();
        $this->commonStrings = \org\allbinary\string\CommonStrings::getInstance_0();
        $this->ANIMATION_FEATURES = 'Animation Features: Vector: ';
        $this->IMAGE_LABEL = ' Image: ';
        $this->IMAGE_GRAPHICS_ARRAY = 'Image Array: ';
        $this->IMAGE_GRAPHICS_ROTATION = 'Image Rotate: ';
        $this->SPRITE_QUARTER = ' Sprite Quarter: ';
        $this->SPRITE_FULL = ' Sprite Full: ';
        $this->IS_LOADING_LEVEL_LABEL = ' isLoadingLevel ';
        $this->IS_FEATURE = ' isFeature: ';
        $this->GAME_FEATURE_CONTROLLED = 'GameFeatureControlledInterface: ';
        return $this;
    }
    public function jinit_FeaturedResourceFactory_0() {
        $this->jinit_Object_0();
        $this->initFields_FeaturedResourceFactory();
        return $this;
    }
    public function init_1($level) {
        $size = $this->list->size_0();
        $index = 0;
        for (; ($index < $size); $index = \JR::i32($index + 1)) {
            $featureInterface = $this->list->objectArray[$index];
            $isLoadingLevel = $featureInterface->isLoadingLevel_1($level);
            $isFeature = $featureInterface->isFeature_0();
            $this->logUtil->putF_3((new \org\allbinary\logic\string\StringMaker())->jinit_StringMaker_0()->append_1($this->GAME_FEATURE_CONTROLLED)->append_1($featureInterface->toString_0())->append_1($this->IS_LOADING_LEVEL_LABEL)->append_1(\org\allbinary\game\resource\ResourceLoadingLevelFactory::getInstance_0()->getLevelString_1($level))->append_1(\org\allbinary\string\CommonSeps::getInstance_0()->COLON_SEP)->appendboolean_1($isLoadingLevel)->append_1($this->IS_FEATURE)->appendboolean_1($isFeature)->toString_0(), $this, $this->commonStrings->INIT);
            if (($isLoadingLevel && $isFeature)) {
                $featureInterface->init_1($level);
            }
        }
        $features = \org\allbinary\game\configuration\feature\Features::getInstance_0();
        $graphicsFeatureFactory = \org\allbinary\game\configuration\feature\GraphicsFeatureFactory::getInstance_0();
        $stringBuffer = (new \org\allbinary\logic\string\StringMaker())->jinit_StringMaker_0();
        $stringBuffer->append_1($this->ANIMATION_FEATURES);
        $stringBuffer->appendboolean_1($features->isFeature_1($graphicsFeatureFactory->VECTOR_GRAPHICS));
        $stringBuffer->append_1($this->IMAGE_LABEL);
        $stringBuffer->appendboolean_1($features->isFeature_1($graphicsFeatureFactory->IMAGE_GRAPHICS));
        $this->logUtil->putF_3($stringBuffer->toString_0(), $this, $this->commonStrings->INIT);
        if ($features->isFeature_1($graphicsFeatureFactory->IMAGE_GRAPHICS)) {
            $stringBuffer->delete_2(0, $stringBuffer->length_0());
            $stringBuffer->append_1($this->IMAGE_GRAPHICS_ARRAY);
            $stringBuffer->appendboolean_1($features->isFeature_1($graphicsFeatureFactory->IMAGE_TO_ARRAY_GRAPHICS));
            $stringBuffer->append_1($this->IMAGE_GRAPHICS_ROTATION);
            $stringBuffer->appendboolean_1($features->isFeature_1($graphicsFeatureFactory->IMAGE_TO_ARRAY_GRAPHICS));
            $stringBuffer->append_1($this->SPRITE_QUARTER);
            $stringBuffer->appendboolean_1($features->isFeature_1($graphicsFeatureFactory->SPRITE_QUARTER_ROTATION_GRAPHICS));
            $stringBuffer->append_1($this->SPRITE_FULL);
            $stringBuffer->appendboolean_1($features->isFeature_1($graphicsFeatureFactory->SPRITE_FULL_GRAPHICS));
            $this->logUtil->putF_3($stringBuffer->toString_0(), $this, $this->commonStrings->INIT);
        }
    }
    public function clear_0() {
        $this->list->clear_0();
    }
    public function add_1($featureInterface) {
        $this->logUtil->putF_3((new \org\allbinary\logic\string\StringMaker())->jinit_StringMaker_0()->append_1(\org\allbinary\string\CommonLabels::getInstance_0()->START_LABEL)->append_1(\org\allbinary\logic\string\StringUtil::getInstance_0()->toString_1($featureInterface))->toString_0(), $this, $this->commonStrings->ADD);
        $this->list->add_1($featureInterface);
    }
    public function getList_0() {
        return $this->list;
    }
}

\org\allbinary\game\resource\FeaturedResourceFactory::jclinit();

