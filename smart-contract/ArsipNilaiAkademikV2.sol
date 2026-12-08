// SPDX-License-Identifier: MIT
pragma solidity ^0.8.24;

/**
 * @title ArsipNilaiAkademikV2
 * @notice Arsip manifest rapor sekolah pada jaringan EVM.
 *         V2 menyimpan CID DAN full gateway URL IPFS.
 */
contract ArsipNilaiAkademikV2 {
    address public owner;
    mapping(address => bool) public uploaderDiizinkan;

    struct Arsip {
        string kodeRekap;
        string cidManifest;
        string gatewayUrlManifest;
        bytes32 hashManifest;
        uint256 jumlahDokumen;
        address uploader;
        uint256 waktuCatat;
    }

    mapping(bytes32 => Arsip) private arsipByKodeHash;
    bytes32[] private daftarKodeHash;

    event ArsipDicatat(
        bytes32 indexed kodeRekapHash,
        string kodeRekap,
        string cidManifest,
        string gatewayUrlManifest,
        bytes32 hashManifest,
        uint256 jumlahDokumen,
        address indexed uploader,
        uint256 waktuCatat
    );

    event UploaderDiubah(address indexed uploader, bool diizinkan);
    event KepemilikanDipindahkan(address indexed ownerLama, address indexed ownerBaru);

    modifier onlyOwner() {
        require(msg.sender == owner, "Hanya owner");
        _;
    }

    modifier onlyUploader() {
        require(
            msg.sender == owner || uploaderDiizinkan[msg.sender],
            "Wallet belum diizinkan"
        );
        _;
    }

    constructor() {
        owner = msg.sender;
        uploaderDiizinkan[msg.sender] = true;
        emit UploaderDiubah(msg.sender, true);
    }

    function setUploader(address uploader, bool diizinkan) external onlyOwner {
        require(uploader != address(0), "Alamat uploader kosong");
        uploaderDiizinkan[uploader] = diizinkan;
        emit UploaderDiubah(uploader, diizinkan);
    }

    function transferOwnership(address ownerBaru) external onlyOwner {
        require(ownerBaru != address(0), "Owner baru kosong");
        address ownerLama = owner;
        owner = ownerBaru;
        uploaderDiizinkan[ownerBaru] = true;
        emit UploaderDiubah(ownerBaru, true);
        emit KepemilikanDipindahkan(ownerLama, ownerBaru);
    }

    function catatArsip(
        string calldata kodeRekap,
        string calldata cidManifest,
        string calldata gatewayUrlManifest,
        bytes32 hashManifest,
        uint256 jumlahDokumen
    ) external onlyUploader {
        require(bytes(kodeRekap).length > 0, "Kode rekap kosong");
        require(bytes(cidManifest).length > 0, "CID manifest kosong");
        require(bytes(gatewayUrlManifest).length > 0, "Gateway URL kosong");
        require(hashManifest != bytes32(0), "Hash manifest kosong");
        require(jumlahDokumen > 0, "Jumlah dokumen harus > 0");

        bytes32 kodeHash = keccak256(bytes(kodeRekap));
        require(
            bytes(arsipByKodeHash[kodeHash].kodeRekap).length == 0,
            "Kode rekap sudah tercatat"
        );

        arsipByKodeHash[kodeHash] = Arsip({
            kodeRekap: kodeRekap,
            cidManifest: cidManifest,
            gatewayUrlManifest: gatewayUrlManifest,
            hashManifest: hashManifest,
            jumlahDokumen: jumlahDokumen,
            uploader: msg.sender,
            waktuCatat: block.timestamp
        });

        daftarKodeHash.push(kodeHash);

        emit ArsipDicatat(
            kodeHash,
            kodeRekap,
            cidManifest,
            gatewayUrlManifest,
            hashManifest,
            jumlahDokumen,
            msg.sender,
            block.timestamp
        );
    }

    function cekArsipAda(string calldata kodeRekap) external view returns (bool) {
        bytes32 kodeHash = keccak256(bytes(kodeRekap));
        return bytes(arsipByKodeHash[kodeHash].kodeRekap).length > 0;
    }

    function getArsip(string calldata kodeRekap)
        external
        view
        returns (
            string memory kodeRekapTersimpan,
            string memory cidManifest,
            string memory gatewayUrlManifest,
            bytes32 hashManifest,
            uint256 jumlahDokumen,
            address uploader,
            uint256 waktuCatat
        )
    {
        bytes32 kodeHash = keccak256(bytes(kodeRekap));
        Arsip storage data = arsipByKodeHash[kodeHash];
        require(bytes(data.kodeRekap).length > 0, "Arsip tidak ditemukan");

        return (
            data.kodeRekap,
            data.cidManifest,
            data.gatewayUrlManifest,
            data.hashManifest,
            data.jumlahDokumen,
            data.uploader,
            data.waktuCatat
        );
    }

    function totalArsip() external view returns (uint256) {
        return daftarKodeHash.length;
    }

    function getKodeHashAt(uint256 index) external view returns (bytes32) {
        return daftarKodeHash[index];
    }
}
