<?php
// Generated Code Do Not Modify
namespace org\allbinary\game\layer\building;

class BuildingInfoHudPaintable extends \org\allbinary\game\layer\SelectionHudPaintable {
    public $logUtil = null;
    public $HEALTH = null;
    public $productivityHud = null;
    public $efficiencyHud = null;
    public $healthHud = null;
    public $maxHealthHud = null;
    public $rtsLayer = null;
    public $currentHealth = 0;
    public static $jci_BuildingInfoHudPaintable = false;
    public static $instance = null;

    public static function jclinit() {
        if (self::$jci_BuildingInfoHudPaintable) {
            return;
        }
        self::$jci_BuildingInfoHudPaintable = true;
        self::$instance = (new \org\allbinary\game\layer\building\BuildingInfoHudPaintable())->jinit_BuildingInfoHudPaintable_0();
    }

    public function initFields_BuildingInfoHudPaintable() {
        $this->logUtil = \org\allbinary\logic\communication\log\LogUtil::getInstance_0();
        $this->HEALTH = 'Health:';
        $this->rtsLayer = \org\allbinary\game\layer\NullPathFindingLayer::$NULL_PATH_FINDING_LAYER;
        $this->currentHealth = 0;
        return $this;
    }
    public static function getInstance_0() {
        return self::$instance;
    }
    public function jinit_BuildingInfoHudPaintable_0() {
        $this->jinit_SelectionHudPaintable_0();
        $this->initFields_BuildingInfoHudPaintable();
        $numberStringHudFactory = \org\allbinary\game\ag\layer\hud\basic\NumberStringHudFactory::getInstance_0();
        $productivityHud = $numberStringHudFactory->NULL_NUMBER_STRING_HUD;
        $efficiencyHud = $numberStringHudFactory->NULL_NUMBER_STRING_HUD;
        $healthHud = $numberStringHudFactory->NULL_NUMBER_STRING_HUD;
        $maxHealthHud = $numberStringHudFactory->NULL_NUMBER_STRING_HUD;
        try {
            $basicHudFactory = \org\allbinary\game\graphics\hud\BasicHudFactory::getInstance_0();
            $basicColor = $this->getBasicColorP_0();
            $textX = $this->textX;
            $y = $this->y;
            $productivityHud = (new \org\allbinary\game\layer\building\BuildingInfoHudPaintable_BuildingNumberHud())->jinit_BuildingInfoHudPaintable_BuildingNumberHud_9('Productivity:', 999, $basicHudFactory, $basicColor, $textX, $y, 1, 0, true);
            $efficiencyHud = (new \org\allbinary\game\layer\building\BuildingInfoHudPaintable_BuildingNumberHud())->jinit_BuildingInfoHudPaintable_BuildingNumberHud_9('Efficiency:', 999, $basicHudFactory, $basicColor, $textX, $y, 2, 0, false);
            $healthHud = (new \org\allbinary\game\layer\building\BuildingInfoHudPaintable_BuildingNumberHud())->jinit_BuildingInfoHudPaintable_BuildingNumberHud_9($this->HEALTH, 99999, $basicHudFactory, $basicColor, $textX, $y, 3, 0, true);
            $maxHealthHud = (new \org\allbinary\game\layer\building\BuildingInfoHudPaintable_BuildingNumberHud())->jinit_BuildingInfoHudPaintable_BuildingNumberHud_9('/ ', 99999, $basicHudFactory, $basicColor, $textX, $y, 3, \JR::i32(\JS::length_0($this->HEALTH) + 1), false);
        } catch (\Throwable $jxN79821) {
            $jcN79821 = \JR::caught($jxN79821);
            if (($jcN79821 instanceof \java\lang\Exception)) {
                $e = $jcN79821;
            $commonStrings = \org\allbinary\string\CommonStrings::getInstance_0();
            $this->logUtil->put_4($commonStrings->EXCEPTION, $this, $commonStrings->CONSTRUCTOR, $e);
            } else {
                throw $jxN79821;
            }
        }
        $this->productivityHud = $productivityHud;
        $this->efficiencyHud = $efficiencyHud;
        $this->healthHud = $healthHud;
        $this->maxHealthHud = $maxHealthHud;
        return $this;
    }
    public function updateMeasurement_1($graphics) {
        $font = $graphics->getFont_0();
        $totalLength = \JR::i32(\JS::length_0($this->HEALTH) + \org\allbinary\logic\math\MathUtil::getInstance_0()->getTotalDigits_1($this->currentHealth));
        $this->maxHealthHud->setX_1(\JR::arith('PLUS', $this->textX, \org\allbinary\graphics\font\MyFontProcessor::defaultStringWidth_2($font, $totalLength)));
        $this->myFontProcessor = \org\allbinary\graphics\font\MyFontProcessor::getInstance_0();
    }
    public function setBasicColorP_1($basicColor) {
        parent::setBasicColorP_1($basicColor);
        $this->productivityHud->setBasicColorP_1($basicColor);
        $this->efficiencyHud->setBasicColorP_1($basicColor);
        $this->healthHud->setBasicColorP_1($basicColor);
        $this->maxHealthHud->setBasicColorP_1($basicColor);
    }
    public function paint_1($graphics) {
        parent::paint_1($graphics);
        $this->myFontProcessor->process_1($graphics);
        $this->productivityHud->paint_1($graphics);
        $this->efficiencyHud->paint_1($graphics);
        $this->healthHud->paint_1($graphics);
        $this->maxHealthHud->paint_1($graphics);
        $this->getAnimationInterface_0()->paintXY_3($graphics, $this->imageX, $this->y);
    }
    public function updateSelectionInfo_0() {
        $buildingLayer = $this->rtsLayer;
        $this->setName_1($buildingLayer->getName_0());
        $this->setAnimationInterface_1($buildingLayer->getVerticleBuildAnimationInterface_0());
        $this->productivityHud->set_1($buildingLayer->getProductivity_0());
        $this->efficiencyHud->set_1(\JR::idiv($buildingLayer->getEfficiency_0(), 100));
        $this->currentHealth = $buildingLayer->getHealthInterface_0()->getHealth_0();
        $this->healthHud->set_1($this->currentHealth);
        $this->myFontProcessor = $this->updateMyFontProcessor;
        $this->maxHealthHud->set_1($buildingLayer->getHealthInterface_0()->getMaxHealth_0());
    }
    public function setRtsLayer_1($rtsLayer) {
        $this->rtsLayer = $rtsLayer;
    }
}

class BuildingInfoHudPaintable_BuildingNumberHud extends \org\allbinary\game\ag\layer\hud\basic\NumberStringHud {
    public $baseTextX = 0;
    public $baseY = 0;
    public $row = 0;
    public $prefixLength = 0;
    public $positionBeforeMeasurement = false;
    public static $jci_BuildingInfoHudPaintable_BuildingNumberHud = false;

    public static function jclinit() {
        if (self::$jci_BuildingInfoHudPaintable_BuildingNumberHud) {
            return;
        }
        self::$jci_BuildingInfoHudPaintable_BuildingNumberHud = true;
    }

    public function initFields_BuildingInfoHudPaintable_BuildingNumberHud() {
        return $this;
    }
        public function jinit_BuildingInfoHudPaintable_BuildingNumberHud_9($label, $maximum, $basicHudFactory, $basicColor, $baseTextX, $baseY, $row, $prefixLength, $positionBeforeMeasurement) {
            $this->jinit_NumberStringHud_6($label, $maximum, $basicHudFactory->ABSOLUTE, $basicHudFactory->HORIZONTAL, 0, $basicColor);
            $this->initFields_BuildingInfoHudPaintable_BuildingNumberHud();
            $this->baseTextX = $baseTextX;
            $this->baseY = $baseY;
            $this->row = $row;
            $this->prefixLength = $prefixLength;
            $this->positionBeforeMeasurement = $positionBeforeMeasurement;
            return $this;
        }
        public function updateMeasurement_1($graphics) {
            if ((!$this->positionBeforeMeasurement)) {
                parent::updateMeasurement_1($graphics);
            }
            $font = $graphics->getFont_0();
            $this->updateMaxWidth = \JR::i32($this->baseTextX + \JR::i32($this->prefixLength * $font->getHeight_0()));
            $this->updateMaxHeight = \JR::i32($this->baseY + \JR::i32($this->row * $font->getHeight_0()));
            if ($this->positionBeforeMeasurement) {
                parent::updateMeasurement_1($graphics);
            }
        }
}

\org\allbinary\game\layer\building\BuildingInfoHudPaintable::jclinit();
\org\allbinary\game\layer\building\BuildingInfoHudPaintable_BuildingNumberHud::jclinit();

