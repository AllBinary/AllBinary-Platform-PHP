<?php
// Generated Code Do Not Modify
namespace org\allbinary\game\resource;

class ResourceRelativeRelationshipFactory extends \java\lang\Object_ implements \org\allbinary\game\resource\ResourceRelativeRelationshipFactoryInterface {
    public $basicArrayListUtil = null;
    public $hashtable = null;
    public $initialized = false;
    public static $jci_ResourceRelativeRelationshipFactory = false;

    public static function jclinit() {
        if (self::$jci_ResourceRelativeRelationshipFactory) {
            return;
        }
        self::$jci_ResourceRelativeRelationshipFactory = true;
    }

    public function initFields_ResourceRelativeRelationshipFactory() {
        $this->basicArrayListUtil = \org\allbinary\util\BasicArrayListUtil::getInstance_0();
        $this->hashtable = \org\allbinary\logic\StdUtil::getInstance_0()->createHashtable_0();
        return $this;
    }

    public function jinit_ResourceRelativeRelationshipFactory_0() {
        $this->jinit_Object_0();
        $this->initFields_ResourceRelativeRelationshipFactory();
        return $this;
    }
    public function init_1($level) {
        $this->setInitialized_1(true);
    }
    public function getResourceRelativeRelationshipList_1($resource) {
        $listCanBeNull = $this->hashtable->get_1($resource);
        if (($listCanBeNull === null)) {
            return $this->basicArrayListUtil->getImmutableInstance_0();
        }
        return $listCanBeNull;
    }
    public function addResourceRelativeRelationship_2($resource, $hardPoint) {
        $list = $this->getResourceRelativeRelationshipList_1($resource);
        if ((\JR::same($list, $this->basicArrayListUtil->getImmutableInstance_0()))) {
            $list = (new \org\allbinary\util\BasicArrayListD())->jinit_BasicArrayListD_0();
        }
        $list->add_1($hardPoint);
        $this->hashtable->put_2($resource, $list);
    }
    public function isLoadingLevel_1($level) {
        return false;
    }
    public function isFeature_0() {
        return false;
    }
    public function setInitialized_1($initialized) {
        $this->initialized = $initialized;
    }
    public function isInitialized_0() {
        return $this->initialized;
    }
}

\org\allbinary\game\resource\ResourceRelativeRelationshipFactory::jclinit();

