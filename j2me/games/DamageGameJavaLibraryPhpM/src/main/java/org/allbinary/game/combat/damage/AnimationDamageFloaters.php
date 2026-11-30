<?php
// Generated Code Do Not Modify
namespace org\allbinary\game\combat\damage;

class AnimationDamageFloaters extends \org\allbinary\game\combat\damage\DamageFloaters {
    public $logUtil = null;
    public $layerInterface = null;
    public $animationInterfaceArray = null;
    public $circularIndexUtil = null;
    public $dx = 0;
    public $dy = 0;
    public static $jci_AnimationDamageFloaters = false;

    public static function jclinit() {
        if (self::$jci_AnimationDamageFloaters) {
            return;
        }
        self::$jci_AnimationDamageFloaters = true;
    }

    public function initFields_AnimationDamageFloaters() {
        $this->logUtil = \org\allbinary\logic\communication\log\LogUtil::getInstance_0();
        return $this;
    }
    public function jinit_AnimationDamageFloaters_4($layerInterface, $animationInterfaceArray, $dx, $dy) {
        $this->jinit_DamageFloaters_0();
        $this->initFields_AnimationDamageFloaters();
        $this->animationInterfaceArray = $animationInterfaceArray;
        $index = \JR::i32(\count($this->animationInterfaceArray) - 1);
        for (; ($index >= 0); $index = \JR::i32($index - 1)) {
            $this->animationInterfaceArray[$index]->setFrame_1(\JR::i32($this->animationInterfaceArray[$index]->getSize_0() - 1));
        }
        $this->layerInterface = $layerInterface;
        $this->circularIndexUtil = \org\allbinary\util\CircularIndexUtil::createInstance_1(\count($this->animationInterfaceArray));
        $this->dx = $dx;
        $this->dy = $dy;
        return $this;
    }
    public function add_1($damage) {
        $i = $this->circularIndexUtil->getIndex_0();
        $this->animationInterfaceArray[$i]->setFrame_1(0);
        $this->circularIndexUtil->next_0();
    }
    public function paint_1($graphics) {
        try {
            $viewPosition = $this->layerInterface->getViewPosition_0();
            $x = $viewPosition->getX_0();
            $y = $viewPosition->getY_0();
            $index = 0;
            for (; ($index < \count($this->animationInterfaceArray)); $index = \JR::i32($index + 1)) {
                $animationInterface = $this->animationInterfaceArray[$index];
                if (($animationInterface->getFrame_0() < \JR::i32($animationInterface->getAnimationSize_0() - 1))) {
                    $delta = \JR::i32($animationInterface->getFrame_0() * 20);
                    $animationInterface->paintXY_3($graphics, \JR::i32($x + $this->dx), \JR::i32(\JR::i32($y - $delta) + $this->dy));
                    $animationInterface->nextFrame_0();
                }
            }
        } catch (\Throwable $jxN71998) {
            $jcN71998 = \JR::caught($jxN71998);
            if (($jcN71998 instanceof \java\lang\Exception)) {
                $e = $jcN71998;
            $commonStrings = \org\allbinary\string\CommonStrings::getInstance_0();
            $canvasStrings = \org\allbinary\graphics\displayable\CanvasStrings::getInstance_0();
            $this->logUtil->put_4($commonStrings->EXCEPTION, $this, $canvasStrings->PAINT, $e);
            } else {
                throw $jxN71998;
            }
        }
    }
}

\org\allbinary\game\combat\damage\AnimationDamageFloaters::jclinit();

