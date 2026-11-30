<?php
// Generated Code Do Not Modify
namespace admin\taghelpers;

class WorkFlowHelperFactory extends \java\lang\Object_ implements \admin\taghelpers\TagHelperFactoryInterface {
    public static $jci_WorkFlowHelperFactory = false;
    public static $CLASSNAME = 'admin.taghelpers.WorkFlowHelper';
    public static $FACTORYNAME = 'WorkFlowHelperFactory';

    public static function jclinit() {
        if (self::$jci_WorkFlowHelperFactory) {
            return;
        }
        self::$jci_WorkFlowHelperFactory = true;
    }

    public function initFields_WorkFlowHelperFactory() {
        return $this;
    }
    public function jinit_WorkFlowHelperFactory_0() {
        $this->jinit_Object_0();
        $this->initFields_WorkFlowHelperFactory();
        return $this;
    }
    public function getInstance_2($hashMap, $pageContext) {
        return \admin\taghelpers\HelperFactory::getInstance_4(self::$FACTORYNAME, self::$CLASSNAME, $hashMap, $pageContext);
    }
}

\admin\taghelpers\WorkFlowHelperFactory::jclinit();

