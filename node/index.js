import express from 'express';
import { ethers } from "ethers";

// -----------------------------------
// Express Setup
// -----------------------------------
const app = express();
app.use(express.json());
app.use(express.urlencoded({ extended: true }));

const port = 3535;
app.listen(port, () => {
    console.log(`Server started on port ${port}`);
});


// -----------------------------------
// Blockchain Setup
// -----------------------------------

 

//for bnb
const provider = new ethers.JsonRpcProvider(
    "https://bsc-dataseed.binance.org"
 );
const contractAddress = "0xD15689aCFc48ffb279AC3Aaa774c4D7Aef2A6246";
//for bnb



//for angh
// const provider = new ethers.JsonRpcProvider(
//     "https://rpc.anghscan.org"
//  );

// const contractAddress = "0x4Cb66f27Cd412a1Ad059764fb0313f9a13437e1D";
//for angh

// ABI
const minABI = [
	{
		"inputs": [
			{
				"internalType": "contract IERC20",
				"name": "tokenAddress",
				"type": "address"
			}
		],
		"stateMutability": "nonpayable",
		"type": "constructor"
	},
	{
		"anonymous": false,
		"inputs": [
			{
				"indexed": true,
				"internalType": "address",
				"name": "account",
				"type": "address"
			},
			{
				"indexed": false,
				"internalType": "uint256",
				"name": "value",
				"type": "uint256"
			}
		],
		"name": "Withdraw",
		"type": "event"
	},
	{
		"anonymous": false,
		"inputs": [
			{
				"indexed": true,
				"internalType": "address",
				"name": "account",
				"type": "address"
			}
		],
		"name": "_createPoolWallet",
		"type": "event"
	},
	{
		"anonymous": false,
		"inputs": [
			{
				"indexed": true,
				"internalType": "address",
				"name": "account",
				"type": "address"
			},
			{
				"indexed": false,
				"internalType": "uint256",
				"name": "amount",
				"type": "uint256"
			},
			{
				"indexed": false,
				"internalType": "uint256",
				"name": "pool",
				"type": "uint256"
			}
		],
		"name": "addBalance",
		"type": "event"
	},
	{
		"anonymous": false,
		"inputs": [
			{
				"indexed": true,
				"internalType": "address",
				"name": "account",
				"type": "address"
			},
			{
				"indexed": false,
				"internalType": "uint256",
				"name": "amount",
				"type": "uint256"
			},
			{
				"indexed": false,
				"internalType": "uint256",
				"name": "pool",
				"type": "uint256"
			}
		],
		"name": "deductBalance",
		"type": "event"
	},
	{
		"inputs": [
			{
				"internalType": "address",
				"name": "account",
				"type": "address"
			},
			{
				"internalType": "uint256",
				"name": "amount",
				"type": "uint256"
			},
			{
				"internalType": "uint256",
				"name": "pool",
				"type": "uint256"
			}
		],
		"name": "addPoolBalance",
		"outputs": [],
		"stateMutability": "nonpayable",
		"type": "function"
	},
	{
		"inputs": [
			{
				"internalType": "uint256",
				"name": "",
				"type": "uint256"
			}
		],
		"name": "adminPoolWallet",
		"outputs": [
			{
				"internalType": "uint256",
				"name": "",
				"type": "uint256"
			}
		],
		"stateMutability": "view",
		"type": "function"
	},
	{
		"inputs": [
			{
				"internalType": "address",
				"name": "admin",
				"type": "address"
			}
		],
		"name": "changeAdmin",
		"outputs": [],
		"stateMutability": "nonpayable",
		"type": "function"
	},
	{
		"inputs": [
			{
				"internalType": "address",
				"name": "userAddress",
				"type": "address"
			}
		],
		"name": "createPoolWallet",
		"outputs": [],
		"stateMutability": "nonpayable",
		"type": "function"
	},
	{
		"inputs": [
			{
				"internalType": "address",
				"name": "account",
				"type": "address"
			},
			{
				"internalType": "uint256",
				"name": "amount",
				"type": "uint256"
			},
			{
				"internalType": "uint256",
				"name": "pool",
				"type": "uint256"
			}
		],
		"name": "deductPoolBalance",
		"outputs": [],
		"stateMutability": "nonpayable",
		"type": "function"
	},
	{
		"inputs": [
			{
				"internalType": "address",
				"name": "user",
				"type": "address"
			},
			{
				"internalType": "uint256",
				"name": "pool",
				"type": "uint256"
			}
		],
		"name": "getBalance",
		"outputs": [
			{
				"internalType": "uint256",
				"name": "",
				"type": "uint256"
			}
		],
		"stateMutability": "view",
		"type": "function"
	},
	{
		"inputs": [
			{
				"internalType": "uint256",
				"name": "pool",
				"type": "uint256"
			}
		],
		"name": "getadminpoolwallet",
		"outputs": [
			{
				"internalType": "uint256",
				"name": "",
				"type": "uint256"
			}
		],
		"stateMutability": "view",
		"type": "function"
	},
	{
		"inputs": [
			{
				"internalType": "address",
				"name": "tokenAddress",
				"type": "address"
			},
			{
				"internalType": "address",
				"name": "account",
				"type": "address"
			},
			{
				"internalType": "uint256",
				"name": "amount",
				"type": "uint256"
			}
		],
		"name": "ownerWithdraw",
		"outputs": [],
		"stateMutability": "nonpayable",
		"type": "function"
	},
	{
		"inputs": [],
		"name": "registration_amount",
		"outputs": [
			{
				"internalType": "uint256",
				"name": "",
				"type": "uint256"
			}
		],
		"stateMutability": "view",
		"type": "function"
	},
	{
		"inputs": [],
		"name": "tokenContract",
		"outputs": [
			{
				"internalType": "contract IERC20",
				"name": "",
				"type": "address"
			}
		],
		"stateMutability": "view",
		"type": "function"
	},
	{
		"inputs": [
			{
				"internalType": "address",
				"name": "account",
				"type": "address"
			},
			{
				"internalType": "uint256",
				"name": "amount",
				"type": "uint256"
			}
		],
		"name": "transferAmount",
		"outputs": [],
		"stateMutability": "nonpayable",
		"type": "function"
	},
	{
		"inputs": [
			{
				"internalType": "address",
				"name": "",
				"type": "address"
			},
			{
				"internalType": "uint256",
				"name": "",
				"type": "uint256"
			}
		],
		"name": "userWallet",
		"outputs": [
			{
				"internalType": "uint256",
				"name": "",
				"type": "uint256"
			}
		],
		"stateMutability": "view",
		"type": "function"
	},
	{
		"inputs": [
			{
				"internalType": "address",
				"name": "",
				"type": "address"
			}
		],
		"name": "walletCreated",
		"outputs": [
			{
				"internalType": "bool",
				"name": "",
				"type": "bool"
			}
		],
		"stateMutability": "view",
		"type": "function"
	},
	{
		"inputs": [
			{
				"internalType": "uint256",
				"name": "amount",
				"type": "uint256"
			}
		],
		"name": "withdrawNative",
		"outputs": [],
		"stateMutability": "nonpayable",
		"type": "function"
	},
	{
		"stateMutability": "payable",
		"type": "receive"
	}
];
// ---------------------------------------------------
// Helper: Send Contract Transaction
// ---------------------------------------------------

async function sendTxn(method, params, privateKey) {
    try {
        const wallet = new ethers.Wallet(privateKey, provider);
        const contract = new ethers.Contract(contractAddress, minABI, wallet);

        if (!contract[method]) {
            throw new Error(`Method "${method}" does not exist on contract`);
        }

        let gasEstimate;
        try {
            gasEstimate = await contract.estimateGas[method](...params);
        } catch (err) {
            console.error("Gas estimation failed:", err);
            gasEstimate = 300000n;   // fallback
        }

        const tx = await contract[method](...params, {
            gasLimit: gasEstimate * 2n
        });

        const receipt = await tx.wait();
        return receipt;

    } catch (err) {
        throw new Error(err.reason || err.message);
    }
}





 




app.post("/transferAmount", async (req, res) => {
    const { recipients, amounts, private_key } = req.body;

    if (!recipients || !amounts || !private_key) {
        return res.status(400).send({
            status: false,
            message: "Missing parameters. Required: recipients, amounts, private_key"
        });
    }

    try {
        const receipt = await sendTxn(
            "transferAmount",
            [recipients, amounts],
            private_key
        );

        res.send({
            status: true,
            message: "Transaction successful",
            data: receipt
        });
    } catch (err) {
        res.status(500).send({
            status: false,
            message: "Transaction failed",
            data: err.message
        });
    }
});


// ---------------------------------------------------
// POST: addPoolBalance
// ---------------------------------------------------
app.post("/addPoolBalance", async (req, res) => {
    const { recipients, amounts, pool, private_key } = req.body;

    if (!recipients || !amounts || !pool || !private_key) {
        return res.status(400).send({
            status: false,
            message: "Missing parameters. Required: recipients, amounts, pool, private_key"
        });
    }

    try {
        const receipt = await sendTxn(
            "addPoolBalance",
            [recipients, amounts, pool],
            private_key
        );

        res.send({
            status: true,
            message: "Transaction successful",
            data: receipt
        });
    } catch (err) {
        res.status(500).send({
            status: false,
            message: "Transaction failed",
            data: err.message
        });
    }
});


// ---------------------------------------------------
// POST: deductPoolBalance
// ---------------------------------------------------
app.post("/deductPoolBalance", async (req, res) => {
    const { recipients, amounts, pool, private_key } = req.body;

    if (!recipients || !amounts || !pool || !private_key) {
        return res.status(400).send({
            status: false,
            message: "Missing parameters. Required: recipients, amounts, pool, private_key"
        });
    }

    try {
        const receipt = await sendTxn(
            "deductPoolBalance",
            [recipients, amounts, pool],
            private_key
        );

        res.send({
            status: true,
            message: "Transaction successful",
            data: receipt
        });
    } catch (err) {
        res.status(500).send({
            status: false,
            message: "Transaction failed",
            data: err.message
        });
    }
});


// ---------------------------------------------------
// GET: getBalance
// ---------------------------------------------------
app.get("/getbalance/:user/:pool", async (req, res) => {
    try {
        const { user, pool } = req.params;
        const contract = new ethers.Contract(contractAddress, minABI, provider);
        const balance = await contract.getBalance(user, pool);
        res.send({ balance: balance.toString() });
    } catch (err) {
        res.status(500).send({ error: err.message });
    }
});

app.post("/get-address", (req, res) => {
    try {
        const { privateKey } = req.body;
        if (!privateKey) {
            return res.status(400).json({ error: "privateKey is required" });
        }
        const wallet = new ethers.Wallet(privateKey);
        return res.json({
            address: wallet.address
        });

    } catch (err) {
        return res.status(400).json({ error: "Invalid private key" });
    }
});



// ---------------------------------------------------
// Health Check
// ---------------------------------------------------
app.get("/", (req, res) => {
    res.send({
        status: true,
        message: "Server is running"
    });
});
