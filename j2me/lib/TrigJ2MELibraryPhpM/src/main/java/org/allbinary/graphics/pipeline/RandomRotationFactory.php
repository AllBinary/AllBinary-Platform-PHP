<?php
// Generated Code Do Not Modify
namespace org\allbinary\graphics\pipeline;

class RandomRotationFactory extends \java\lang\Object_ {
    public $myRandomFactory = null;
    public $angleFactory = null;
    public static $jci_RandomRotationFactory = false;
    public static $instance = null;

    public static function jclinit() {
        if (self::$jci_RandomRotationFactory) {
            return;
        }
        self::$jci_RandomRotationFactory = true;
        self::$instance = (new \org\allbinary\graphics\pipeline\RandomRotationFactory())->jinit_RandomRotationFactory_0();
    }

    public function initFields_RandomRotationFactory() {
        $this->myRandomFactory = \org\allbinary\game\rand\MyRandomFactory::getInstance_0();
        $this->angleFactory = \org\allbinary\math\AngleFactory::getInstance_0();
        return $this;
    }

    public function jinit_RandomRotationFactory_0() {
        $this->jinit_Object_0();
        $this->initFields_RandomRotationFactory();
        return $this;
    }
    public static function getInstance_0() {
        return self::$instance;
    }
    public function getInstanceList_2($vector, $howMuch) {
        $graphicsPipe = (new \org\allbinary\graphics\pipeline\BasicGraphicsPipeline())->jinit_BasicGraphicsPipeline_1($vector);
        $graphicsPipe->createMatrix_0();
        $graphicsPipe->rotateToAngle_1($this->angleFactory->getAt_1($this->getNextRandomAngle_1($howMuch)));
        return $graphicsPipe->getMatrix_0();
    }
    public function getNextRandomAngle_1($howMuch) {
        return $this->myRandomFactory->getNextInt_1(\JR::i32($howMuch * 10));
    }
}

\org\allbinary\graphics\pipeline\RandomRotationFactory::jclinit();

