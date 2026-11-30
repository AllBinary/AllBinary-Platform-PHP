<?php
// Generated Code Do Not Modify
namespace org\allbinary\game\combat\damage;

class PtsDamageFloaters extends \org\allbinary\game\combat\damage\DamageFloaters {
    public $basicSetColorUtil = null;
    public $layerInterface = null;
    public $lastDamage = null;
    public $lastDamageString = null;
    public $lastDamageStringSizeArray = null;
    public $circularIndexUtil = null;
    public $primitiveLongUtil = null;
    public $myRandomFactory = null;
    public static $jci_PtsDamageFloaters = false;
    public static $basicColorArrayIndexer = null;

    public static function jclinit() {
        if (self::$jci_PtsDamageFloaters) {
            return;
        }
        self::$jci_PtsDamageFloaters = true;
        self::$basicColorArrayIndexer = (new \org\allbinary\graphics\color\BasicColorArrayIndexer())->jinit_BasicColorArrayIndexer_1(\JR::arr([\org\allbinary\graphics\color\BasicColorFactory::getInstance_0()->WHITE, \org\allbinary\graphics\color\BasicColorFactory::getInstance_0()->RED, \org\allbinary\graphics\color\BasicColorFactory::getInstance_0()->YELLOW, \org\allbinary\graphics\color\BasicColorFactory::getInstance_0()->BLUE]));
    }

    public function initFields_PtsDamageFloaters() {
        $this->basicSetColorUtil = \org\allbinary\graphics\color\BasicColorSetUtil::getInstance_0();
        $this->lastDamage = \JR::newArray(5, 0);
        $this->lastDamageString = \JR::newArray2(5, 0, 0);
        $this->lastDamageStringSizeArray = \JR::newArray(5, 0);
        $this->circularIndexUtil = \org\allbinary\util\CircularIndexUtil::createInstance_1(5);
        $this->myRandomFactory = \org\allbinary\game\rand\MyRandomFactory::getInstance_0();
        return $this;
    }
    public function jinit_PtsDamageFloaters_1($layerInterface) {
        $this->jinit_DamageFloaters_0();
        $this->initFields_PtsDamageFloaters();
        $this->primitiveLongUtil = \org\allbinary\logic\math\PrimitiveLongUtil::createPowerOfTen_1(100000);
        $this->layerInterface = $layerInterface;
        $CHAR_ARRAY = \org\allbinary\logic\java\character\CharArrayFactory::getInstance_0()->getZeroCharArray_0();
        $index = \JR::i32(\count($this->lastDamageString) - 1);
        for (; ($index >= 0); $index = \JR::i32($index - 1)) {
            $this->lastDamageString[$index] = $CHAR_ARRAY;
        }
        return $this;
    }
    public function add_1($damage) {
        $index = $this->circularIndexUtil->getIndex_0();
        $this->lastDamage[$index] = $damage;
        $this->lastDamageString[$index] = $this->primitiveLongUtil->getCharArray_1($this->lastDamage[$index]);
        $this->lastDamageStringSizeArray[$index] = $this->primitiveLongUtil->getCurrentTotalDigits_0();
        $this->circularIndexUtil->next_0();
    }
    public function paint_1($graphics) {
        $viewPosition = $this->layerInterface->getViewPosition_0();
        $x = $viewPosition->getX_0();
        $y = $viewPosition->getY_0();
        $index = \JR::i32(\count($this->lastDamage) - 1);
        for (; ($index >= 0); $index = \JR::i32($index - 1)) {
            if (($this->lastDamage[$index] != 0)) {
                $delta = \JR::i32(10 * (\JR::i32($index + 2)));
                $this->basicSetColorUtil->setBasicColorP_2($graphics, self::$basicColorArrayIndexer->get_0());
                $graphics->drawChars_6($this->lastDamageString[$index], 0, $this->lastDamageStringSizeArray[$index], \JR::i32($x - $this->myRandomFactory->getNextInt_1($delta)), \JR::i32($y - $delta), 0);
                self::$basicColorArrayIndexer->next_0();
            }
            $this->lastDamage[$index] = 0;
        }
    }
}

\org\allbinary\game\combat\damage\PtsDamageFloaters::jclinit();

