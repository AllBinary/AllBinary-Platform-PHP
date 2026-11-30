<?php
// Generated Code Do Not Modify
namespace org\allbinary\game\health;

class HealthBarFactory extends \java\lang\Object_ {
    public static $jci_HealthBarFactory = false;

    public static function jclinit() {
        if (self::$jci_HealthBarFactory) {
            return;
        }
        self::$jci_HealthBarFactory = true;
    }

    public function initFields_HealthBarFactory() {
        return $this;
    }

    public function jinit_HealthBarFactory_0() {
        $this->jinit_Object_0();
        $this->initFields_HealthBarFactory();
        return $this;
    }
    public function getInstance_4($layerInterface, $healthInterface, $location, $direction) {
        if (\org\allbinary\graphics\opengles\OpenGLFeatureUtil::getInstance_0()->isAnyThreed_0()) {
            $featuredAnimationInterfaceFactoryInterfaceFactory = \org\allbinary\animation\FeaturedAnimationInterfaceFactoryInterfaceFactory::getInstance_0();
            $healthBarAnimationInterfaceFactory = $featuredAnimationInterfaceFactoryInterfaceFactory->get_1(\org\allbinary\game\health\Health::$NAME);
            return (new \org\allbinary\game\health\HealthBar())->jinit_HealthBar_4($layerInterface, $healthInterface, $healthBarAnimationInterfaceFactory->getInstanceByLocation_2($layerInterface, $location), $direction);
        } else {
            return (new \org\allbinary\game\health\HealthBar())->jinit_HealthBar_4($layerInterface, $healthInterface, (new \org\allbinary\game\health\HealthBarTwodAnimation())->jinit_HealthBarTwodAnimation_2($layerInterface, $location), $direction);
        }
    }
}

\org\allbinary\game\health\HealthBarFactory::jclinit();

