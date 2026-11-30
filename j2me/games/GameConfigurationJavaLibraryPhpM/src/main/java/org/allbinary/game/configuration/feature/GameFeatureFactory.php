<?php
// Generated Code Do Not Modify
namespace org\allbinary\game\configuration\feature;

class GameFeatureFactory extends \java\lang\Object_ {
    public $SOUND = null;
    public $MUSIC = null;
    public $SCREEN_SHAKE = null;
    public $POST_IMAGE_LOADING_MODIFICATION = null;
    public $HEALTH_BARS = null;
    public $DAMAGE_FLOATERS = null;
    public $GAME_INPUT_LAYER_PROCESSOR = null;
    public $ARTIFICIAL_INTELLEGENCE_PROCESSOR = null;
    public $COLLIDABLE_INTERFACE_LAYER_PROCESSOR = null;
    public $TICKABLE_LAYER_PROCESSOR = null;
    public $CHEATING = null;
    public $DROPPED_ITEMS = null;
    public $DROPPED_ITEMS_FROM_DEATH = null;
    public $TEST_DESTROYED_LAYER_PROCESSOR = null;
    public $COLLISIONS_WITH_SOURCE = null;
    public $COLLISIONS_FORCED_TWO_DIMENSIONAL = null;
    public static $jci_GameFeatureFactory = false;
    public static $instance = null;

    public static function jclinit() {
        if (self::$jci_GameFeatureFactory) {
            return;
        }
        self::$jci_GameFeatureFactory = true;
        self::$instance = (new \org\allbinary\game\configuration\feature\GameFeatureFactory())->jinit_GameFeatureFactory_0();
    }

    public function initFields_GameFeatureFactory() {
        $this->SOUND = (new \org\allbinary\game\configuration\feature\GameFeature())->jinit_GameFeature_1('Sound');
        $this->MUSIC = (new \org\allbinary\game\configuration\feature\GameFeature())->jinit_GameFeature_1('Music');
        $this->SCREEN_SHAKE = (new \org\allbinary\game\configuration\feature\Feature())->jinit_Feature_1('Screen Shake');
        $this->POST_IMAGE_LOADING_MODIFICATION = (new \org\allbinary\game\configuration\feature\Feature())->jinit_Feature_1('Post Image Loading Modification (Scaling, Rotation, or Other)');
        $this->HEALTH_BARS = (new \org\allbinary\game\configuration\feature\GameFeature())->jinit_GameFeature_1('Health Bars');
        $this->DAMAGE_FLOATERS = (new \org\allbinary\game\configuration\feature\GameFeature())->jinit_GameFeature_1('Damage Floaters');
        $this->GAME_INPUT_LAYER_PROCESSOR = (new \org\allbinary\game\configuration\feature\GameFeature())->jinit_GameFeature_1('Game Input Layer Processor');
        $this->ARTIFICIAL_INTELLEGENCE_PROCESSOR = (new \org\allbinary\game\configuration\feature\GameFeature())->jinit_GameFeature_1('Artificial Intelligence Layer Processor');
        $this->COLLIDABLE_INTERFACE_LAYER_PROCESSOR = (new \org\allbinary\game\configuration\feature\GameFeature())->jinit_GameFeature_1('Collidable Interface Layer Processor');
        $this->TICKABLE_LAYER_PROCESSOR = (new \org\allbinary\game\configuration\feature\GameFeature())->jinit_GameFeature_1('Tickable Layer Processor');
        $this->CHEATING = (new \org\allbinary\game\configuration\feature\GameFeature())->jinit_GameFeature_1('Cheating');
        $this->DROPPED_ITEMS = (new \org\allbinary\game\configuration\feature\GameFeature())->jinit_GameFeature_1('Drops');
        $this->DROPPED_ITEMS_FROM_DEATH = (new \org\allbinary\game\configuration\feature\GameFeature())->jinit_GameFeature_1('Drops from Dead');
        $this->TEST_DESTROYED_LAYER_PROCESSOR = (new \org\allbinary\game\configuration\feature\GameFeature())->jinit_GameFeature_1('Destroyed Layer Processor');
        $this->COLLISIONS_WITH_SOURCE = (new \org\allbinary\game\configuration\feature\GameFeature())->jinit_GameFeature_1('Allow Collisions With Source');
        $this->COLLISIONS_FORCED_TWO_DIMENSIONAL = (new \org\allbinary\game\configuration\feature\GameFeature())->jinit_GameFeature_1('Collisions Forced Two Dimensional');
        return $this;
    }
    public static function getInstance_0() {
        return self::$instance;
    }
    public function jinit_GameFeatureFactory_0() {
        $this->jinit_Object_0();
        $this->initFields_GameFeatureFactory();
        return $this;
    }
}

\org\allbinary\game\configuration\feature\GameFeatureFactory::jclinit();

