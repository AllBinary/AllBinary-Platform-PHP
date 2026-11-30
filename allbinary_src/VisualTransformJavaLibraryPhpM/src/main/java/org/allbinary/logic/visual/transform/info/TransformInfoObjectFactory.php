<?php
// Generated Code Do Not Modify
namespace org\allbinary\logic\visual\transform\info;

class TransformInfoObjectFactory extends \java\lang\Object_ {
    public $logUtil = null;
    public static $jci_TransformInfoObjectFactory = false;
    public static $instance = null;

    public static function jclinit() {
        if (self::$jci_TransformInfoObjectFactory) {
            return;
        }
        self::$jci_TransformInfoObjectFactory = true;
        self::$instance = (new \org\allbinary\logic\visual\transform\info\TransformInfoObjectFactory())->jinit_TransformInfoObjectFactory_0();
    }

    public function initFields_TransformInfoObjectFactory() {
        $this->logUtil = \org\allbinary\logic\communication\log\LogUtil::getInstance_0();
        return $this;
    }
    public static function getInstance_0() {
        return self::$instance;
    }
    public function jinit_TransformInfoObjectFactory_0() {
        $this->jinit_Object_0();
        $this->initFields_TransformInfoObjectFactory();
        return $this;
    }
    public function getInstance_2($abeClientInformation, $transformInfoInterface) {
        try {
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->TAGHELPERFACTORY)) {
                $commonStrings = \org\allbinary\string\CommonStrings::getInstance_0();
                $this->logUtil->putF_3(('Creating View: ' . \JR::s($transformInfoInterface->getName_0())), $this, $commonStrings->GET_INSTANCE);
            }
            $params = \JR::newArray(1, null);
            $classes = \JR::newArray(1, null);
            $classes[0] = \JR::classOf('\org\allbinary\logic\visual\transform\info\TransformInfoInterface');
            $params[0] = $transformInfoInterface;
            $anyType = \org\allbinary\logic\system\loader\AbeFactory::getInstance_0()->getInstance_4($abeClientInformation, $transformInfoInterface->getObjectFile_0(), $classes, $params);
            if (($anyType === null)) {
                if (($transformInfoInterface !== null)) {
                    $stringBuffer = (new \org\allbinary\logic\string\StringMaker())->jinit_StringMaker_0();
                    $stringBuffer->append_1("\nNo Such View Name: ");
                    $stringBuffer->append_1($transformInfoInterface->getName_0());
                    $stringBuffer->append_1("\nNo Such View Object: ");
                    $stringBuffer->append_1($transformInfoInterface->getObjectFile_0());
                    throw \JR::t((new \java\lang\Exception())->jinit_Exception_1($stringBuffer->toString_0()));
                } else {
                    throw \JR::t((new \java\lang\Exception())->jinit_Exception_1('No Such View Object since transformInfo is null'));
                }
            }
            return $anyType;
        } catch (\Throwable $jxN70148) {
            $jcN70148 = \JR::caught($jxN70148);
            if (($jcN70148 instanceof \org\allbinary\logic\system\security\licensing\LicensingException)) {
                $e = $jcN70148;
            $error = 'Failed To Get Instance: ';
            if (($transformInfoInterface !== null)) {
                $error = (\JR::s($error) . \JR::s($transformInfoInterface->getName_0()));
            }
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->TAGHELPERFACTORYERROR)) {
                $commonStrings = \org\allbinary\string\CommonStrings::getInstance_0();
                $this->logUtil->put_4($error, $this, $commonStrings->GET_INSTANCE, $e);
            }
            throw \JR::t($e);
            } else if (($jcN70148 instanceof \java\lang\Exception)) {
                $e = $jcN70148;
            $error = 'Failed To Get Instance: ';
            if (($transformInfoInterface !== null)) {
                $error = (\JR::s($error) . \JR::s($transformInfoInterface->getName_0()));
            }
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->TAGHELPERFACTORYERROR)) {
                $commonStrings = \org\allbinary\string\CommonStrings::getInstance_0();
                $this->logUtil->put_4($error, $this, $commonStrings->GET_INSTANCE, $e);
            }
            throw \JR::t($e);
            } else {
                throw $jxN70148;
            }
        }
    }
}

\org\allbinary\logic\visual\transform\info\TransformInfoObjectFactory::jclinit();

