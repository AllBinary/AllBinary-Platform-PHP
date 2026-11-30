<?php
// Generated Code Do Not Modify
namespace org\allbinary\business\user;

class NewUserFactory extends \java\lang\Object_ {
    public static $jci_NewUserFactory = false;

    public static function jclinit() {
        if (self::$jci_NewUserFactory) {
            return;
        }
        self::$jci_NewUserFactory = true;
    }

    public function initFields_NewUserFactory() {
        return $this;
    }
    public function jinit_NewUserFactory_0() {
        $this->jinit_Object_0();
        $this->initFields_NewUserFactory();
        return $this;
    }
    public static function getInstance_0() {
        return (new \org\allbinary\business\user\modules\User())->jinit_User_0();
    }
    public static function getInstance_1($transformInfoInterface) {
        $httpTransformInfoInterface = $transformInfoInterface;
        $httpServletRequest = $httpTransformInfoInterface->getPageContext_0()->getRequest_0();
        $hashMap = (new \org\allbinary\logic\communication\http\request\RequestParams())->jinit_RequestParams_1($httpServletRequest)->toHashMap_0();
        $role = $httpTransformInfoInterface->getPropertiesHashMap_0()->get_1(\JS::toString_0(\org\allbinary\business\user\role\UserRoleData::$NAME));
        $hashMap->put_2(\JS::toString_0(\org\allbinary\business\user\role\UserRoleData::$NAME), $role);
        return \org\allbinary\business\user\CreateUserFactory::getInstance_1($hashMap);
    }
    public static function getInstance_2($httpServletRequest, $propertiesHashMap) {
        if (($propertiesHashMap !== null)) {
            $requestHashMap = (new \org\allbinary\logic\communication\http\request\RequestParams())->jinit_RequestParams_1($httpServletRequest)->toHashMap_0();
            $roleString = $propertiesHashMap->get_1(\JS::toString_0(\org\allbinary\business\user\role\UserRoleData::$NAME));
            $requestHashMap->put_2(\JS::toString_0(\org\allbinary\business\user\role\UserRoleData::$NAME), $roleString);
            return \org\allbinary\business\user\CreateUserFactory::getInstance_1($requestHashMap);
        } else {
            throw \JR::t((new \java\lang\Exception())->jinit_Exception_1('Null HashMap'));
        }
    }
}

\org\allbinary\business\user\NewUserFactory::jclinit();

