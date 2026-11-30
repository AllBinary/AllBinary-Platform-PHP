<?php
// Generated Code Do Not Modify
namespace org\allbinary\business\user\commerce\money\payment\types;

class AuthorizationTypeFactory extends \java\lang\Object_ {
    public $NONE = null;
    public $VOICE = null;
    public $RETINAL = null;
    public $IMAGE = null;
    public $DNA = null;
    public $PRINT = null;
    public $CHIP = null;
    public static $jci_AuthorizationTypeFactory = false;
    public static $instance = null;

    public static function jclinit() {
        if (self::$jci_AuthorizationTypeFactory) {
            return;
        }
        self::$jci_AuthorizationTypeFactory = true;
        self::$instance = (new \org\allbinary\business\user\commerce\money\payment\types\AuthorizationTypeFactory())->jinit_AuthorizationTypeFactory_0();
    }

    public function initFields_AuthorizationTypeFactory() {
        $this->NONE = (new \org\allbinary\business\user\commerce\money\payment\types\AuthorizationType())->jinit_AuthorizationType_1('None');
        $this->VOICE = (new \org\allbinary\business\user\commerce\money\payment\types\AuthorizationType())->jinit_AuthorizationType_1('Voice');
        $this->RETINAL = (new \org\allbinary\business\user\commerce\money\payment\types\AuthorizationType())->jinit_AuthorizationType_1('Retinal');
        $this->IMAGE = (new \org\allbinary\business\user\commerce\money\payment\types\AuthorizationType())->jinit_AuthorizationType_1('Image');
        $this->DNA = (new \org\allbinary\business\user\commerce\money\payment\types\AuthorizationType())->jinit_AuthorizationType_1('DNA');
        $this->PRINT = (new \org\allbinary\business\user\commerce\money\payment\types\AuthorizationType())->jinit_AuthorizationType_1('Print');
        $this->CHIP = (new \org\allbinary\business\user\commerce\money\payment\types\AuthorizationType())->jinit_AuthorizationType_1('Chip');
        return $this;
    }

    public function jinit_AuthorizationTypeFactory_0() {
        $this->jinit_Object_0();
        $this->initFields_AuthorizationTypeFactory();
        return $this;
    }
    public static function getInstance_0() {
        return self::$instance;
    }
}

\org\allbinary\business\user\commerce\money\payment\types\AuthorizationTypeFactory::jclinit();

