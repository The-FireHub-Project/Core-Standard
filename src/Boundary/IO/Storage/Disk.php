<?php declare(strict_types = 1);

/**
 * This file is part of the FireHub Project ecosystem
 *
 * @author Danijel Galić <danijel.galic@outlook.com>
 * @copyright 2026-present The FireHub Project - All rights reserved
 * @license https://opensource.org/license/Apache-2-0 Apache License, Version 2.0
 *
 * @php-version >=8.0
 * @package Core
 */

namespace FireHub\Core\Boundary\IO\Storage;

use FireHub\Core\Boundary\IO\Stream\Readable;
use FireHub\Core\Type\ {
    Hash\Digest, Media\MediaType, Temporal\DateTime
};
use FireHub\Core\Meta\Enum\ {
    Hash\Algorithm, IO\Storage\IdentityRelation, IO\Storage\TransferSafety
};

/**
 * ### Storage disk
 *
 * Represents a configured storage resource that provides a unified interface for accessing and managing stored
 * objects, independently of the underlying storage technology.
 *
 * Available operations depend on the capabilities of the underlying storage driver.
 * @since 1.0.0
 */
interface Disk {

    /**
     * ### Determines whether the disk supports reading
     * @since 1.0.0
     *
     * @return bool True if reading is supported, false otherwise.
     */
    public function isReadable ():bool;

    /**
     * ### Determines whether the disk supports writing
     * @since 1.0.0
     *
     * @return bool True if writing is supported, false otherwise.
     */
    public function isWritable ():bool;

    /**
     * ### Determines whether the disk supports physical path resolution
     * @since 1.0.0
     *
     * @return bool True if physical path resolution is supported, false otherwise.
     */
    public function isLocatable ():bool;

    /**
     * ### Checks whether the storage driver supports object identification
     *
     * Indicates whether the underlying storage driver implements the identity-aware capability.
     *
     * This does not guarantee that the identity of every storage object can be reliably determined.
     * @since 1.0.0
     *
     * @return bool True if the underlying storage driver supports object identification, false otherwise.
     */
    public function isIdentityAware ():bool;

    /**
     * ### Determines whether a stored object exists
     * @since 1.0.0
     *
     * @param non-empty-string|\FireHub\Core\Boundary\IO\Storage\Path $path <p>
     * Logical path of the stored object.
     * </p>
     *
     * @return bool True if the stored object exists, false otherwise.
     */
    public function exists (string|Path $path):bool;

    /**
     * ### Determines whether a stored object is missing
     * @since 1.0.0
     *
     * @param non-empty-string|\FireHub\Core\Boundary\IO\Storage\Path $path <p>
     * Logical path of the stored object.
     * </p>
     *
     * @return bool True if the stored object does not exist, false otherwise.
     */
    public function missing (string|Path $path):bool;

    /**
     * ### Gets the identity of a storage object
     *
     * Returns a canonical, opaque identifier representing the underlying storage object independently of the
     * registered disk name.
     *
     * The object does not need to exist for its identity to be determined. Object identities are intended for
     * comparison rather than direct object access.
     * @since 1.0.0
     *
     * @param non-empty-string|\FireHub\Core\Boundary\IO\Storage\Path $path <p>
     * Logical path of the storage object.
     * </p>
     *
     * @return null|non-empty-string Canonical object identity, or null if the identity
     * cannot be reliably determined.
     */
    public function identity (string|Path $path):?string;

    /**
     * ### Compares the identity of two storage objects
     *
     * Determines the relationship between a storage object addressed by this disk and a storage object addressed by
     * another disk.
     *
     * The addressed objects do not need to exist for their identities to be compared.
     *
     * Returns an unknown relationship if the underlying storage drivers do not provide sufficient information to
     * reliably compare the addressed objects.
     * @since 1.0.0
     *
     * @param non-empty-string|\FireHub\Core\Boundary\IO\Storage\Path $path <p>
     * Logical path of the storage object addressed by this disk.
     * </p>
     * @param \FireHub\Core\Boundary\IO\Storage\Disk $other <p>
     * Storage disk addressing the other storage object.
     * </p>
     * @param non-empty-string|\FireHub\Core\Boundary\IO\Storage\Path $other_path <p>
     * Logical path of the storage object addressed by the other disk.
     * </p>
     *
     * @return \FireHub\Core\Meta\Enum\IO\Storage\IdentityRelation Relationship between the addressed storage objects.
     */
    public function compareIdentity (string|Path $path, Disk $other, string|Path $other_path):IdentityRelation;

    /**
     * ### Gets the contents of a stored object
     * @since 1.0.0
     *
     * @param non-empty-string|\FireHub\Core\Boundary\IO\Storage\Path $path <p>
     * Logical path of the stored object.
     * </p>
     *
     * @return string Complete contents of the stored object.
     */
    public function get (string|Path $path):string;

    /**
     * ### Stores the contents of an object
     *
     * Creates a new stored object or replaces the contents of an existing one.
     * @since 1.0.0
     *
     * @param non-empty-string|\FireHub\Core\Boundary\IO\Storage\Path $path <p>
     * Logical path of the stored object.
     * </p>
     * @param string $contents <p>
     * Contents to store.
     * </p>
     *
     * @return void
     */
    public function put (string|Path $path, string $contents):void;

    /**
     * ### Deletes a stored object
     *
     * This operation has no effect if the stored object does not exist.
     * @since 1.0.0
     *
     * @param non-empty-string|\FireHub\Core\Boundary\IO\Storage\Path $path <p>
     * Logical path of the stored object.
     * </p>
     *
     * @return void
     */
    public function delete (string|Path $path):void;

    /**
     * ### Opens a readable stream for a stored object
     *
     * The caller is responsible for closing the returned stream.
     * @since 1.0.0
     *
     * @param non-empty-string|\FireHub\Core\Boundary\IO\Storage\Path $path <p>
     * Logical path of the stored object.
     * </p>
     *
     * @return \FireHub\Core\Boundary\IO\Stream\Readable Readable stream positioned at the beginning of the stored
     * object.
     */
    public function readStream (string|Path $path):Readable;

    /**
     * ### Stores the contents of a readable stream
     *
     * Reads from the current stream position until the end of the stream. The source stream remains owned by the
     * caller.
     * @since 1.0.0
     *
     * @param non-empty-string|\FireHub\Core\Boundary\IO\Storage\Path $path <p>
     * Logical path of the stored object.
     * </p>
     * @param \FireHub\Core\Boundary\IO\Stream\Readable $stream <p>
     * Source stream containing the contents to store.
     * </p>
     *
     * @return void
     */
    public function writeStream (string|Path $path, Readable $stream):void;

    /**
     * ### Resolves the physical path of a stored object
     * @since 1.0.0
     *
     * @param non-empty-string|\FireHub\Core\Boundary\IO\Storage\Path $path <p>
     * Logical path of the stored object.
     * </p>
     *
     * @return non-empty-string Canonical absolute filesystem path.
     */
    public function locate (string|Path $path):string;

    /**
     * ### Appends contents to a stored object
     *
     * Creates the object if it does not exist.
     * @since 1.0.0
     *
     * @param non-empty-string|\FireHub\Core\Boundary\IO\Storage\Path $path <p>
     * Logical path of the stored object.
     * </p>
     * @param string $contents <p>
     * Contents to append.
     * </p>
     *
     * @return void
     */
    public function append (string|Path $path, string $contents):void;

    /**
     * ### Prepends contents to a stored object
     *
     * Creates the object if it does not exist.
     * @since 1.0.0
     *
     * @param non-empty-string|\FireHub\Core\Boundary\IO\Storage\Path $path <p>
     * Logical path of the stored object.
     * </p>
     * @param string $contents <p>
     * Contents to prepend.
     * </p>
     *
     * @return void
     */
    public function prepend (string|Path $path, string $contents):void;

    /**
     * ### Appends stream contents to a stored object
     *
     * Creates the object if it does not exist.
     *
     * The supplied stream remains owned by the caller.
     * @since 1.0.0
     *
     * @param non-empty-string|\FireHub\Core\Boundary\IO\Storage\Path $path <p>
     * Logical path of the stored object.
     * </p>
     * @param \FireHub\Core\Boundary\IO\Stream\Readable $stream <p>
     * Source stream.
     * </p>
     *
     * @return void
     */
    public function appendStream (string|Path $path, Readable $stream):void;

    /**
     * ### Determines whether the disk supports extending stored contents
     *
     * Indicates driver capability rather than filesystem access permissions.
     * @since 1.0.0
     *
     * @return bool True if the disk supports append and prepend operations.
     */
    public function isAppendable ():bool;

    /**
     * ### Copies a stored object
     *
     * Copies the contents of an existing stored object to another logical path within the same storage disk.
     *
     * If the destination object already exists, it is replaced.
     *
     * Copying an existing object to itself has no effect.
     * @since 1.0.0
     *
     * @param non-empty-string|\FireHub\Core\Boundary\IO\Storage\Path $source <p>
     * Logical path of the source object.
     * </p>
     * @param non-empty-string|\FireHub\Core\Boundary\IO\Storage\Path $destination <p>
     * Logical path of the destination object.
     * </p>
     *
     * @return void
     */
    public function copy (string|Path $source, string|Path $destination):void;

    /**
     * ### Moves a stored object
     *
     * Moves an existing stored object to another logical path within the same storage disk.
     *
     * If the destination object already exists, it is replaced.
     *
     * Moving an existing object to itself has no effect.
     * @since 1.0.0
     *
     * @param non-empty-string|\FireHub\Core\Boundary\IO\Storage\Path $source <p>
     * Logical path of the source object.
     * </p>
     * @param non-empty-string|\FireHub\Core\Boundary\IO\Storage\Path $destination <p>
     * Logical path of the destination object.
     * </p>
     *
     * @return void
     */
    public function move (string|Path $source, string|Path $destination):void;

    /**
     * ### Determines whether the disk supports copying stored objects
     *
     * Indicates whether copying is supported directly by the storage driver or through an alternative storage
     * implementation.
     *
     * Does not guarantee that a particular object can be copied.
     * @since 1.0.0
     *
     * @return bool True if copying stored objects is supported.
     */
    public function isCopyable ():bool;

    /**
     * ### Determines whether the disk supports moving stored objects
     *
     * Indicates whether moving is supported directly by the storage driver or through an alternative storage
     * implementation.
     *
     * Does not guarantee that a particular object can be moved.
     * @since 1.0.0
     *
     * @return bool True if moving stored objects is supported.
     */
    public function isMovable ():bool;

    /**
     * ### Lists stored objects within a directory
     *
     * Lists only objects directly contained within the specified directory.
     * @since 1.0.0
     *
     * @param null|non-empty-string|\FireHub\Core\Boundary\IO\Storage\Path $directory [optional] <p>
     * Logical directory path or null to list from the storage root.
     * </p>
     *
     * @return iterable<int, \FireHub\Core\Boundary\IO\Storage\Path> Logical paths of stored objects relative to the
     * storage root.
     */
    public function files (null|string|Path $directory = null):iterable;

    /**
     * ### Recursively lists stored objects within a directory
     *
     * Includes objects directly contained within the specified directory and objects within all descendant directories.
     * @since 1.0.0
     *
     * @param null|non-empty-string|\FireHub\Core\Boundary\IO\Storage\Path $directory [optional] <p>
     * Logical directory path or null to list from the storage root.
     * </p>
     *
     * @return iterable<int, \FireHub\Core\Boundary\IO\Storage\Path> Logical paths of stored objects relative to the
     * storage root.
     */
    public function allFiles (null|string|Path $directory = null):iterable;

    /**
     * ### Lists storage directories
     *
     * Lists only directories directly contained within the specified directory.
     * @since 1.0.0
     *
     * @param null|non-empty-string|\FireHub\Core\Boundary\IO\Storage\Path $directory [optional] <p>
     * Logical directory path or null to list from the storage root.
     * </p>
     *
     * @return iterable<int, \FireHub\Core\Boundary\IO\Storage\Path> Logical paths of storage directories relative to
     * the storage root.
     */
    public function directories (null|string|Path $directory = null):iterable;

    /**
     * ### Recursively lists storage directories
     *
     * Includes all descendant directories of the specified directory. The specified directory itself is not included.
     * @since 1.0.0
     *
     * @param null|non-empty-string|\FireHub\Core\Boundary\IO\Storage\Path $directory [optional] <p>
     * Logical directory path or null to list from the storage root.
     * </p>
     *
     * @return iterable<int, \FireHub\Core\Boundary\IO\Storage\Path> Logical paths of storage directories relative to
     * the storage root.
     */
    public function allDirectories (null|string|Path $directory = null):iterable;

    /**
     * ### Determines whether the disk supports listing stored objects and directories
     *
     * Indicates storage driver capability rather than actual access permissions.
     * @since 1.0.0
     *
     * @return bool True if listing stored objects and directories is supported.
     */
    public function isListable ():bool;

    /**
     * ### Determines whether a storage directory exists
     *
     * Determines whether the specified logical path identifies an existing storage directory.
     *
     * If no directory is specified, the storage root is inspected. A path identifying a stored object produces false.
     * @since 1.0.0
     *
     * @param null|non-empty-string|\FireHub\Core\Boundary\IO\Storage\Path $directory [optional] <p>
     * Logical directory path or null to inspect the storage root.
     * </p>
     *
     * @return bool True if the specified storage directory exists.
     */
    public function directoryExists (null|string|Path $directory = null):bool;

    /**
     * ### Determines whether a storage directory is missing
     *
     * Determines whether the specified logical path does not identify an existing storage directory.
     *
     * If no directory is specified, the storage root is inspected. A path identifying a stored object produces true.
     * @since 1.0.0
     *
     * @param null|non-empty-string|\FireHub\Core\Boundary\IO\Storage\Path $directory [optional] <p>
     * Logical directory path or null to inspect the storage root.
     * </p>
     *
     * @return bool True if the specified storage directory does not exist.
     */
    public function directoryMissing (null|string|Path $directory = null):bool;

    /**
     * ### Creates a storage directory
     *
     * Creates a directory at the specified logical storage path.
     *
     * Creating an existing directory has no effect. Recursive creation includes all missing parent directories.
     *
     * If recursive creation is disabled, the parent directory must already exist.
     * @since 1.0.0
     *
     * @param non-empty-string|\FireHub\Core\Boundary\IO\Storage\Path $directory <p>
     * Logical path of the directory to create.
     * </p>
     * @param bool $recursive [optional] <p>
     * Whether missing parent directories should also be created.
     * </p>
     *
     * @return void
     */
    public function makeDirectory (string|Path $directory, bool $recursive = false):void;

    /**
     * ### Deletes a storage directory
     *
     * Deletes the directory at the specified logical storage path.
     *
     * Deleting a nonexistent directory has no effect. Recursive deletion includes all descendant objects and
     * directories.
     *
     * If recursive deletion is disabled, the directory must be empty.
     *
     * Recursive deletion is not guaranteed to be atomic. The storage root cannot be deleted through this operation.
     * @since 1.0.0
     *
     * @param non-empty-string|\FireHub\Core\Boundary\IO\Storage\Path $directory <p>
     * Logical path of the directory to delete.
     * </p>
     * @param bool $recursive [optional] <p>
     * Whether descendant objects and directories should also be deleted.
     * </p>
     *
     * @return void
     */
    public function deleteDirectory (string|Path $directory, bool $recursive = false):void;

    /**
     * ### Copies a storage directory
     *
     * Recursively copies the source directory and its descendant objects and directories to the specified destination.
     *
     * Empty directories are preserved. The destination parent directory must already exist. The destination path
     * must not identify an existing object or directory.
     *
     * Copying an existing directory to itself has no effect. Copying a directory into one of its descendants is not
     * permitted.
     *
     * Metadata preservation depends on the storage driver. Directory copying is not guaranteed to be atomic.
     * @since 1.0.0
     *
     * @param non-empty-string|\FireHub\Core\Boundary\IO\Storage\Path $source <p>
     * Logical path of the source directory.
     * </p>
     * @param non-empty-string|\FireHub\Core\Boundary\IO\Storage\Path $destination <p>
     * Logical path of the destination directory.
     * </p>
     *
     * @return void
     */
    public function copyDirectory (string|Path $source, string|Path $destination):void;

    /**
     * ### Moves a storage directory
     *
     * Moves the source directory and its descendant objects and directories to the specified destination.
     *
     * Empty directories are preserved. The destination parent directory must already exist. The destination path
     * must not identify an existing object or directory.
     *
     * Moving an existing directory to itself has no effect. Moving a directory into one of its descendants is not
     * permitted.
     *
     * After a successful move, the source directory no longer exists unless both paths identify the same directory.
     *
     * Metadata preservation and atomicity depend on the storage driver.
     * @since 1.0.0
     *
     * @param non-empty-string|\FireHub\Core\Boundary\IO\Storage\Path $source <p>
     * Logical path of the source directory.
     * </p>
     * @param non-empty-string|\FireHub\Core\Boundary\IO\Storage\Path $destination <p>
     * Logical path of the destination directory.
     * </p>
     *
     * @return void
     */
    public function moveDirectory (string|Path $source, string|Path $destination):void;

    /**
     * ### Determines whether the disk supports directory awareness
     *
     * Indicates whether the disk supports determining the existence of physical or logical storage directories.
     *
     * This method indicates capabilities rather than actual storage access permissions.
     * @since 1.0.0
     *
     * @return bool True if directory awareness is supported.
     */
    public function isDirectoryAware ():bool;

    /**
     * ### Determines whether the disk supports directory modification
     *
     * Indicates whether the disk supports creating and deleting storage directories.
     *
     * This method indicates capabilities rather than actual storage access permissions.
     * @since 1.0.0
     *
     * @return bool True if directory modification is supported.
     */
    public function isDirectoryWritable ():bool;

    /**
     * ### Determines whether the disk supports copying storage directories
     *
     * Indicates whether the disk supports copying complete storage directory trees.
     *
     * This method indicates capabilities rather than actual storage access permissions.
     * @since 1.0.0
     *
     * @return bool True if directory copying is supported.
     */
    public function isDirectoryCopyable ():bool;

    /**
     * ### Determines whether the disk supports moving storage directories
     *
     * Indicates whether the disk supports moving complete storage directory trees.
     *
     * This method indicates capabilities rather than actual storage access permissions.
     * @since 1.0.0
     *
     * @return bool True if directory moving is supported.
     */
    public function isDirectoryMovable ():bool;

    /**
     * ### Retrieves stored object metadata
     * @since 1.0.0
     *
     * @param non-empty-string|\FireHub\Core\Boundary\IO\Storage\Path $path <p>
     * Logical path of the stored object.
     * </p>
     *
     * @return \FireHub\Core\Boundary\IO\Storage\Metadata Stored object metadata.
     */
    public function metadata (string|Path $path):Metadata;

    /**
     * ### Retrieves the stored object size
     * @since 1.0.0
     *
     * @param non-empty-string|\FireHub\Core\Boundary\IO\Storage\Path $path <p>
     * Logical path of the stored object.
     * </p>
     *
     * @return non-negative-int Stored object size in bytes.
     */
    public function size (string|Path $path):int;

    /**
     * ### Retrieves the stored object last modification time
     *
     * Returns null if the underlying storage driver supports metadata retrieval but cannot provide the last
     * modification time.
     * @since 1.0.0
     *
     * @param non-empty-string|\FireHub\Core\Boundary\IO\Storage\Path $path <p>
     * Logical path of the stored object.
     * </p>
     *
     * @return null|\FireHub\Core\Type\Temporal\DateTime<non-empty-string> Last modification time or null if
     * unavailable.
     */
    public function lastModified (string|Path $path):?DateTime;

    /**
     * ### Determines whether the disk supports metadata retrieval
     *
     * Determines whether the underlying storage driver implements the metadata retrieval capability.
     * @since 1.0.0
     *
     * @return bool True if metadata retrieval is supported.
     */
    public function isMetadataAware ():bool;

    /**
     * ### Returns the MIME type of stored object
     * @since 1.0.0
     *
     * @param non-empty-string|\FireHub\Core\Boundary\IO\Storage\Path $path <p>
     * Logical path of the stored object.
     * </p>
     *
     * @return null|\FireHub\Core\Type\Media\MediaType Detected Internet media type, or null if it cannot be determined.
     */
    public function mimeType (string|Path $path):?MediaType;

    /**
     * ### Checks whether MIME type detection is supported
     * @since 1.0.0
     *
     * @return bool True if MIME type detection is supported, false otherwise.
     */
    public function isMimeTypeAware ():bool;

    /**
     * ### Gets the checksum of a stored object
     *
     * Retrieves or calculates a checksum representing the complete contents of the stored object.
     * @since 1.0.0
     *
     * @param non-empty-string|\FireHub\Core\Boundary\IO\Storage\Path $path <p>
     * Logical path of the stored object.
     * </p>
     * @param \FireHub\Core\Meta\Enum\Hash\Algorithm $algorithm [optional] <p>
     * Hashing algorithm used to calculate the checksum.
     * </p>
     *
     * @return \FireHub\Core\Type\Hash\Digest Checksum of the stored object.
     */
    public function checksum (string|Path $path, Algorithm $algorithm = Algorithm::SHA256):Digest;

    /**
     * ### Checks whether the disk supports checksum retrieval
     *
     * Determines whether the underlying storage driver supports retrieving or calculating checksums of stored objects.
     * @since 1.0.0
     *
     * @return bool True if the disk supports checksum retrieval, false otherwise.
     */
    public function isChecksumAware ():bool;

    /**
     * ### Gets the total storage capacity
     *
     * Returns the total capacity of the storage resource represented by the underlying driver.
     * @since 1.0.0
     *
     * @return null|non-negative-int Total storage capacity in bytes, or null if unknown, unavailable, or unlimited.
     */
    public function capacity ():?int;

    /**
     * ### Gets the available storage space
     *
     * Returns the storage space available for additional data.
     * @since 1.0.0
     *
     * @return null|non-negative-int Available storage space in bytes, or null if unknown, unavailable, or unlimited.
     */
    public function freeSpace ():?int;

    /**
     * ### Gets the used storage space
     *
     * Returns the amount of storage space occupied within the storage resource represented by the underlying driver.
     * @since 1.0.0
     *
     * @return null|non-negative-int Used storage space in bytes, or null if unavailable or unknown.
     */
    public function usedSpace ():?int;

    /**
     * ### Checks whether the storage driver supports capacity retrieval
     *
     * Indicates whether the underlying storage driver implements the capacity-aware capability.
     *
     * This does not guarantee that every storage space measurement is available.
     * @since 1.0.0
     *
     * @return bool True if the underlying storage driver supports capacity retrieval, false otherwise.
     */
    public function isCapacityAware ():bool;

    /**
     * ### Determines transfer safety
     *
     * Determines whether writing to another storage disk may compromise the addressed source storage object.
     *
     * Returns an unknown safety assessment if sufficient information cannot be obtained from the underlying storage
     * drivers.
     * @since 1.0.0
     *
     * @param non-empty-string|\FireHub\Core\Boundary\IO\Storage\Path $source <p>
     * Logical source storage path.
     * </p>
     * @param \FireHub\Core\Boundary\IO\Storage\Disk $destination_disk <p>
     * Destination storage disk.
     * </p>
     * @param non-empty-string|\FireHub\Core\Boundary\IO\Storage\Path $destination <p>
     * Logical destination storage path.
     * </p>
     *
     * @return \FireHub\Core\Meta\Enum\IO\Storage\TransferSafety Safety of transferring the source object to the
     * destination disk.
     */
    public function transferSafety (string|Path $source, Disk $destination_disk, string|Path $destination):TransferSafety;

    /**
     * ### Checks whether transfer safety assessment is supported
     * @since 1.0.0
     *
     * @return bool True if the underlying storage driver supports transfer safety assessments.
     */
    public function isTransferAware ():bool;

    /**
     * ### Gets a PHP stream-compatible storage object URL
     * @since 1.0.0
     *
     * @param non-empty-string|\FireHub\Core\Boundary\IO\Storage\Path $path <p>
     * Logical path of an existing stored object.
     * </p>
     *
     * @return non-empty-string PHP stream-compatible location of the stored object.
     */
    public function streamUrl (string|Path $path):string;

    /**
     * ### Determines whether the disk supports stream URLs
     * @since 1.0.0
     *
     * @return bool True when PHP stream-compatible locations are supported.
     */
    public function isStreamUrlAware ():bool;

}