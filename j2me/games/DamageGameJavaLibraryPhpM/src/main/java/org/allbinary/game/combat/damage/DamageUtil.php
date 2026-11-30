<?php
// Generated Code Do Not Modify
namespace org\allbinary\game\combat\damage;

class DamageUtil extends \java\lang\Object_ {
    public $logUtil = null;
    public $COLLIDE = null;
    public static $jci_DamageUtil = false;
    public static $instance = null;

    public static function jclinit() {
        if (self::$jci_DamageUtil) {
            return;
        }
        self::$jci_DamageUtil = true;
        self::$instance = (new \org\allbinary\game\combat\damage\DamageUtil())->jinit_DamageUtil_0();
    }

    public function initFields_DamageUtil() {
        $this->logUtil = \org\allbinary\logic\communication\log\LogUtil::getInstance_0();
        $this->COLLIDE = 'collide';
        return $this;
    }
    public static function getInstance_0() {
        return self::$instance;
    }
    public function jinit_DamageUtil_0() {
        $this->jinit_Object_0();
        $this->initFields_DamageUtil();
        return $this;
    }
    public function process_2($damageableInterface, $damageableInterface2) {
        $damageableInterface->damage_2($damageableInterface2->getDamage_1(0), 0);
    }
    public function debugDamage_2($collidableInterfaceCompositeInterface1, $collidableInterfaceCompositeInterface) {
        $collidableDestroyableDamageableLayer = $collidableInterfaceCompositeInterface;
        $damage = $collidableDestroyableDamageableLayer->getDamage_1(0);
        if (($damage > 20000)) {
            $stringBuffer = (new \org\allbinary\logic\string\StringMaker())->jinit_StringMaker_0();
            $stringBuffer->append_1('Collision ');
            $stringBuffer->append_1($collidableInterfaceCompositeInterface1->toString_0());
            $stringBuffer->append_1(' with: ');
            $stringBuffer->append_1($collidableInterfaceCompositeInterface->toString_0());
            $stringBuffer->append_1(' damage: ');
            $stringBuffer->appendint_1($damage);
            $this->logUtil->putF_3($stringBuffer->toString_0(), $collidableInterfaceCompositeInterface1, $this->COLLIDE);
        }
    }
}

\org\allbinary\game\combat\damage\DamageUtil::jclinit();

