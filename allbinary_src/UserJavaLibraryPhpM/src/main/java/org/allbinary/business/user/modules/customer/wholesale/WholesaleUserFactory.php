<?php
// Generated Code Do Not Modify
namespace org\allbinary\business\user\modules\customer\wholesale;

class WholesaleUserFactory extends \java\lang\Object_ implements \org\allbinary\business\user\UserFactoryInterface {
    public static $jci_WholesaleUserFactory = false;

    public static function jclinit() {
        if (self::$jci_WholesaleUserFactory) {
            return;
        }
        self::$jci_WholesaleUserFactory = true;
    }

    public function initFields_WholesaleUserFactory() {
        return $this;
    }
    public function jinit_WholesaleUserFactory_0() {
        $this->jinit_Object_0();
        $this->initFields_WholesaleUserFactory();
        return $this;
    }
    public function getInstance_0() {
        return (new \org\allbinary\business\user\modules\customer\wholesale\WholesaleUser())->jinit_WholesaleUser_0();
    }
    public function getInstance_1($hashMap) {
        return (new \org\allbinary\business\user\modules\customer\wholesale\WholesaleUser())->jinit_WholesaleUser_1($hashMap);
    }
}

\org\allbinary\business\user\modules\customer\wholesale\WholesaleUserFactory::jclinit();

