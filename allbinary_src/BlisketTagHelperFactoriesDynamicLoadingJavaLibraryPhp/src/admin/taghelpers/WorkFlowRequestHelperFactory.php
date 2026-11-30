<?php
// Generated Code Do Not Modify
namespace admin\taghelpers;

class WorkFlowRequestHelperFactory extends \java\lang\Object_ implements \admin\taghelpers\TagHelperFactoryInterface {
    public static $jci_WorkFlowRequestHelperFactory = false;
    public static $CLASSNAME = 'admin.taghelpers.WorkFlowHelper';
    public static $FACTORYNAME = 'WorkFlowHelperFactory';

    public static function jclinit() {
        if (self::$jci_WorkFlowRequestHelperFactory) {
            return;
        }
        self::$jci_WorkFlowRequestHelperFactory = true;
    }

    public function initFields_WorkFlowRequestHelperFactory() {
        return $this;
    }
    public function jinit_WorkFlowRequestHelperFactory_0() {
        $this->jinit_Object_0();
        $this->initFields_WorkFlowRequestHelperFactory();
        return $this;
    }
    public function getInstance_2($hashMap, $pageContext) {
        return \admin\taghelpers\HelperFactory::getInstance_4(self::$FACTORYNAME, self::$CLASSNAME, $hashMap, $pageContext);
    }
}

\admin\taghelpers\WorkFlowRequestHelperFactory::jclinit();

