<?php
// Generated Code Do Not Modify
namespace org\allbinary\osgi;

class OSGIActivatorUtil extends \java\lang\Object_ {
    public static $jci_OSGIActivatorUtil = false;

    public static function jclinit() {
        if (self::$jci_OSGIActivatorUtil) {
            return;
        }
        self::$jci_OSGIActivatorUtil = true;
    }

    public function initFields_OSGIActivatorUtil() {
        return $this;
    }
    public function jinit_OSGIActivatorUtil_0() {
        $this->jinit_Object_0();
        $this->initFields_OSGIActivatorUtil();
        return $this;
    }
    public static function registerAsService_3($bundleContext, $anyType, $serviceName) {
        \org\allbinary\osgi\OSGIActivatorUtil::registerAsService_4($bundleContext, $anyType, $serviceName, \org\allbinary\logic\StdUtil::getInstance_0()->createHashtable_0());
    }
    public static function registerAsService_4($bundleContext, $anyType, $serviceName, $properties) {
        $serviceRegistration = $bundleContext->registerService_3($serviceName, $anyType, $properties);
        $serviceReference = $serviceRegistration->getReference_0();
        $serviceReference = $bundleContext->getServiceReference_1($serviceName);
        if ((\JR::same($serviceReference, \org\osgi\framework\NullServiceReferenceFactory::getInstance_0()->NULL_SERVICE_REFERENCE))) {
            throw \JR::t((new \java\lang\Exception())->jinit_Exception_1('No Such Service Reference'));
        }
    }
}

\org\allbinary\osgi\OSGIActivatorUtil::jclinit();

