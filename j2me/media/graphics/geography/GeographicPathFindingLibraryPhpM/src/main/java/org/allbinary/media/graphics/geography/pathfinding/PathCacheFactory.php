<?php
// Generated Code Do Not Modify
namespace org\allbinary\media\graphics\geography\pathfinding;

class PathCacheFactory extends \java\lang\Object_ {
    public $basicArrayListUtil = null;
    public $hashtable = null;
    public static $jci_PathCacheFactory = false;
    public static $pathFactory = null;

    public static function jclinit() {
        if (self::$jci_PathCacheFactory) {
            return;
        }
        self::$jci_PathCacheFactory = true;
        self::$pathFactory = (new \org\allbinary\media\graphics\geography\pathfinding\PathCacheFactory())->jinit_PathCacheFactory_0();
    }

    public function initFields_PathCacheFactory() {
        $this->basicArrayListUtil = \org\allbinary\util\BasicArrayListUtil::getInstance_0();
        $this->hashtable = \org\allbinary\logic\StdUtil::getInstance_0()->createHashtable_0();
        return $this;
    }
    public function jinit_PathCacheFactory_0() {
        $this->jinit_Object_0();
        $this->initFields_PathCacheFactory();
        return $this;
    }
    public static function getInstance_0() {
        return self::$pathFactory;
    }
    public function getSize_0() {
        return $this->hashtable->size_0();
    }
    public function add_2($pathId, $list) {
        $this->hashtable->put_2($pathId, $list);
    }
    public function remove_1($pathId) {
        $this->hashtable->remove_1($pathId);
    }
    public function removeAll_0() {
        $this->hashtable->clear_0();
        if (($this->hashtable->size_0() > 0)) {
            throw \JR::t((new \java\lang\Exception())->jinit_Exception_1('Did not clear'));
        }
    }
    public function getOrCreate_1($pathIdInteger) {
        $listCanBeNull = $this->hashtable->get_1($pathIdInteger);
        if (($listCanBeNull === null)) {
            $listCanBeNull = $this->basicArrayListUtil->getImmutableInstance_0();
        }
        return $listCanBeNull;
    }
}

\org\allbinary\media\graphics\geography\pathfinding\PathCacheFactory::jclinit();

