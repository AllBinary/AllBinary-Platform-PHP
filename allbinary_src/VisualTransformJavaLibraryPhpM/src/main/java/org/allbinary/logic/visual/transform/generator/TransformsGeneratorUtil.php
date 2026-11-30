<?php
// Generated Code Do Not Modify
namespace org\allbinary\logic\visual\transform\generator;

class TransformsGeneratorUtil extends \java\lang\Object_ {
    public $logUtil = null;
    public static $jci_TransformsGeneratorUtil = false;
    public static $instance = null;

    public static function jclinit() {
        if (self::$jci_TransformsGeneratorUtil) {
            return;
        }
        self::$jci_TransformsGeneratorUtil = true;
        self::$instance = (new \org\allbinary\logic\visual\transform\generator\TransformsGeneratorUtil())->jinit_TransformsGeneratorUtil_0();
    }

    public function initFields_TransformsGeneratorUtil() {
        $this->logUtil = \org\allbinary\logic\communication\log\LogUtil::getInstance_0();
        return $this;
    }
    public static function getInstance_0() {
        return self::$instance;
    }
    public function jinit_TransformsGeneratorUtil_0() {
        $this->jinit_Object_0();
        $this->initFields_TransformsGeneratorUtil();
        return $this;
    }
    public function generateComponentsFromObjectConfig_3($abeClientInformation, $transformInfoInterface, $group) {
        if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->VIEW)) {
            $this->logUtil->putF_3(('Started Group: ' . \JR::s($group)), $this, 'generateComponentsFromObjectConfig(2)');
        }
        $transformInfoObjectConfigInterface = $transformInfoInterface->getObjectConfigInterface_0();
        $result = $this->generateComponentsFromObjectConfig_4($abeClientInformation, $transformInfoObjectConfigInterface, $transformInfoInterface, $group);
        if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->VIEW)) {
            $this->logUtil->putF_3(('End Group: ' . \JR::s($group)), $this, 'generateComponentsFromObjectConfig(2)');
        }
        return $result;
    }
    public function generateComponentsFromObjectConfig_4($abeClientInformation, $transformInfoObjectConfigInterface, $transformInfoInterface, $group) {
        if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->VIEW)) {
            $this->logUtil->putF_3(('Started Group: ' . \JR::s($group)), $this, 'generateComponentsFromObjectConfig()');
        }
        $transformInfoObjectConfigComponentVector = $transformInfoObjectConfigInterface->getTransformsGroup_1($group);
        if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->VIEW)) {
            $stringBuffer = (new \org\allbinary\logic\string\StringMaker())->jinit_StringMaker_0();
            $stringBuffer->append_1('Processing ');
            $stringBuffer->appendint_1($transformInfoObjectConfigComponentVector->size_0());
            $stringBuffer->append_1(' Components Group: ');
            $stringBuffer->append_1($group);
            $this->logUtil->putF_3($stringBuffer->toString_0(), $this, 'generateComponentsFromObjectConfig()');
        }
        if (($transformInfoObjectConfigComponentVector->size_0() < 1)) {
            throw \JR::t((new \java\lang\Exception())->jinit_Exception_1('No Pages Generated For Template.'));
        }
        $size = $transformInfoObjectConfigComponentVector->size_0();
        $index = 0;
        for (; ($index < $size); $index = \JR::i32($index + 1)) {
            $transformInfoObjectConfigComponent = $transformInfoObjectConfigComponentVector->get_1($index);
            \org\allbinary\logic\visual\transform\generator\TransformGeneratorUtil::getInstance_0()->generate_3($abeClientInformation, $transformInfoObjectConfigComponent, $transformInfoInterface);
        }
        if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->VIEW)) {
            $this->logUtil->putF_3(('Done Group: ' . \JR::s($group)), $this, 'generateComponentsFromObjectConfig()');
        }
        $stringBuffer = (new \org\allbinary\logic\string\StringMaker())->jinit_StringMaker_0();
        $stringBuffer->append_1('<!-- Generated all template views successfully for View: ');
        $stringBuffer->append_1($transformInfoInterface->getName_0());
        $stringBuffer->append_1('-->');
        return $stringBuffer->toString_0();
    }
}

\org\allbinary\logic\visual\transform\generator\TransformsGeneratorUtil::jclinit();

