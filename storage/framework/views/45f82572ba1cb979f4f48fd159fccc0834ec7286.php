
<?php $__env->startSection('content'); ?>

<section class="content">
    <div class="row">

        <?php $__currentLoopData = $pool; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $p): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
        <div class="col-md-4 col-xl-4">
            <div class="box pull-up">
                <div class="box-body">
                    <div class="row">

                        <div class="col-3 text-left">
                            <i class="cc fs-30 cdr">
                                <img class="ccsymb" src="<?php echo asset('public/images/icon/USD_50.svg'); ?>">
                            </i>
                        </div>

                        <div class="col-9 text-right">
                            <small class="text-danger t psr-10">Pool Balance <?php echo e($p->id); ?> </small><br>
                            <!-- total balance of all users for this pool -->
                            <h5 class="counter mb-0" id="pool_<?php echo e($p->id); ?>_balance">0</h5>
                        </div>

                        <div class="col-12">
                            <div id="sparkline<?php echo e($p->id); ?>" class="mt-10"></div>
                        </div>

                    </div>
                </div>
            </div>
        </div>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

    </div>
</section>

<!-- Web3.js CDN -->
<script src="https://cdn.jsdelivr.net/npm/web3@1.10.0/dist/web3.min.js"></script>

<script>
// ------------------------------
// CONFIG
// ------------------------------
// const RPC_URL = "https://opbnb-mainnet-rpc.bnbchain.org";
// const CONTRACT_ADDRESS = "0xdE621d259B37A50b95cd9CC4C0C1455BA55FA8d0";

const RPC_URL = "https://rpc.anghscan.org";
const CONTRACT_ADDRESS = "0x8569904703fd15b8ac2773519d6e62ad2163da95";


// Pass all user addresses from Laravel
const users = <?php echo json_encode($users->pluck('wallet_address'), 15, 512) ?>;

// Minimal ABI for getBalance
const ABI = [
    {
        "inputs":[
            {"internalType":"address","name":"user","type":"address"},
            {"internalType":"uint256","name":"pool","type":"uint256"}
        ],
        "name":"getBalance",
        "outputs":[{"internalType":"uint256","name":"","type":"uint256"}],
        "stateMutability":"view",
        "type":"function"
    }
];

const web3 = new Web3(RPC_URL);
const contract = new web3.eth.Contract(ABI, CONTRACT_ADDRESS);

// ------------------------------
// SUM ALL USERS PER POOL
// ------------------------------
async function loadPoolBalances() {
    for (let pool = 1; pool <= 18; pool++) {
        let poolTotalWei = BigInt(0);

        for (let i = 0; i < users.length; i++) {
            const user = users[i];
            try {
                const bal = await contract.methods.getBalance(user, pool).call();
                poolTotalWei += BigInt(bal);
            } catch (err) {
                console.error(`Pool ${pool} - User ${user} error`, err);
            }
        }

        // Convert wei → ETH
        const totalEth = web3.utils.fromWei(poolTotalWei.toString(), "ether");

        // Update Blade HTML
        const el = document.getElementById(`pool_${pool}_balance`);
        if (el) el.innerHTML = totalEth;
    }
}

// Load balances on page load
loadPoolBalances();
</script>

<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.admin.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\xampp\htdocs\rehan\THE_ERA\resources\views/manage/admin/pool_wallet.blade.php ENDPATH**/ ?>