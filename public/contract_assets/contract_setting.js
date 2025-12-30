// const rpc = "https://data-seed-prebsc-1-s1.binance.org:8545/";

const main_contract = "0x3AEf45F9847461C0BEEC97dC502e0E7372e09D33"; //main net 
const usdt_token = "0x55d398326f99059fF775485246999027B3197955"; //main net  

const web3Instance = new Web3(window.ethereum);
const mainContract = new web3Instance.eth.Contract(e, main_contract);
const usdtContract = new web3Instance.eth.Contract(usdt, usdt_token);
const owner = '0x9b3709262f2a8d09c98beb36adbfad5e215dd591';
const base_url = 'http://localhost/rehan/cin_08072025/';



async function loadWeb3() {
  if (window.ethereum) {
    window.web3 = web3Instance;
    await window.ethereum.enable();
  } else {
    console.error("No Web3 wallet detected");
  }
}

async function switchToBNB() {
  try {
    await window.ethereum.request({
      method: 'wallet_switchEthereumChain',
      params: [{
        chainId: '0x38'
      }]
    });
  } catch (error) {
    if (error.code === 4902) {
      await window.ethereum.request({
        method: 'wallet_addEthereumChain',
        params: [{
          chainId: '0x38',
          chainName: 'BNB Testnet',
          rpcUrls: ['https://bsc-dataseed.binance.org/'],
          blockExplorerUrls: ['https://bscscan.com'],
          nativeCurrency: {
            name: 'Binance Coin',
            symbol: 'BNB',
            decimals: 18
          }
        }]
      });
    } else {
      console.error("Error switching to Binance Smart Chain:", error);
    }
  }
}

async function getAccount() {
  try {
    const accounts = await ethereum.request({
      method: 'eth_requestAccounts'
    });
    const chainId = await ethereum.request({
      method: 'eth_chainId'
    });
    const numericChainID = Web3.utils.hexToNumber(chainId);
    if (numericChainID !== 56) {
      await switchToBNB();
    }
    return accounts[0];
  } catch (err) {
    console.error(err);
    //  toastr.error("Wallet not connected");
    alert('Wallet not connected');
    return null;
  }
}
async function getGasPrice() {
  try {
    return await web3.eth.getGasPrice();
  } catch (error) {
    console.error("Error fetching gas price:", error);
    return null;
  }
}


async function getCsrf() {
  try {
    const response = await $.ajax({
      method: 'GET',
      url: base_url + 'admin/get_csrf'
    });
    return response; // You can now use this in an await context
  } catch (error) {
    console.error("Error fetching route:", error);
    throw error;
  }
}


function convertTimestamp(timestamp) {
  const date = new Date(timestamp * 1000);
  const options = {
    year: 'numeric',
    month: 'numeric',
    day: 'numeric',
    hour: '2-digit',
    minute: '2-digit',
    //second: '2-digit',
    // timeZoneName: 'short'
    hour12: false
  };
  return date.toLocaleDateString(undefined, options);
}


const base_referral_url = ' ';

function allPackages() {
  return [
    "", "Starter", "Executive", "Achiever", "Pioneer", "Director",
    "Star", "Champion", "Mentor", "Titan", "Platinum",
    "Diamond", "Icon", "Legend", "Ambassador", "President"
  ];
}

async function makeValidator(wallet_address, status) {
  try {
    const account = await getAccount();
    if (!account) return;

    if (account !== owner) {
      toastr.error('Please connect with the owner wallet!');
      return;
    }

    const $elm = $('.btn4');
    $elm.hide();
    $elm.after('<i class="fa fa-spinner fa-pulse fa-1x fa-fw submit-loading"></i>');

    await mainContract.methods.assignValidator(wallet_address, status)
      .send({ from: account })
      .then(async function (receipt) {

        const receiptJson = JSON.stringify(receipt);
        // receiptJson='122222'
        const csrf = await getCsrf();
        const route = base_url + 'admin/store_validator';
        $.ajax({
          method: 'POST',
          url: route,
          data: {
            wallet_address: wallet_address,
            status: status,
            receipt: receiptJson
          },
          headers: {
            'X-CSRF-TOKEN': csrf
          },
          cache: false,
          success: function (resp) {
            $(".submit-loading").remove();
            if (resp.status === 200) {
              notify(resp.msg, "success");
              window.location.reload();
            } else {
              $elm.show();
              notify(resp.msg, "error");
            }
          },
          error: function (xhr) {
            $(".submit-loading").remove();
            $elm.show();
            if (xhr.responseJSON && xhr.responseJSON.errors) {
              $.each(xhr.responseJSON.errors, function (key, value) {
                toastr.error(value);
              });
            } else {
              toastr.error('Unexpected error occurred during AJAX call.');
            }
          }
        });
      })
      .catch(function (error) {
        $(".submit-loading").remove();
        $elm.show();
        console.error("Transaction failed:", error);
        toastr.error("Transaction failed: " + error.message);
      });

  } catch (error) {
    $(".submit-loading").remove();
    $('.btn4').show();
    toastr.error(error.message || "An unexpected error occurred.");
  }
}




async function allowanceAction(wallet_address, status) {
   try {
    const account = await getAccount();
    if (!account) return;
    const $elm = $('.btn4');
    $elm.hide();
    $elm.after('<i class="fa fa-spinner fa-pulse fa-1x fa-fw submit-loading"></i>');

    await mainContract.methods.allowUserByValidator(wallet_address, status)
      .send({ from: account })
      .then(async function (receipt) {

        const receiptJson = JSON.stringify(receipt);
       //  receiptJson='122222'
        const csrf = await getCsrf();
        const route = base_url + 'allowance_action';
        $.ajax({
          method: 'POST',
          url: route,
          data: {
            wallet_address: wallet_address,
            status: status,
            receipt: receiptJson
          },
          headers: {
            'X-CSRF-TOKEN': csrf
          },
          cache: false,
          success: function (resp) {
            $(".submit-loading").remove();
            if (resp.status === 200) {
              notify(resp.msg, "success");
              window.location.reload();
            } else {
              $elm.show();
              notify(resp.msg, "error");
            }
          },
          error: function (xhr) {
            $(".submit-loading").remove();
            $elm.show();
            if (xhr.responseJSON && xhr.responseJSON.errors) {
              $.each(xhr.responseJSON.errors, function (key, value) {
                toastr.error(value);
              });
            } else {
              toastr.error('Unexpected error occurred during AJAX call.');
            }
          }
        });
      })
      .catch(function (error) {
        $(".submit-loading").remove();
        $elm.show();
        console.error("Transaction failed:", error);
        toastr.error("Transaction failed: " + error.message);
      });

  } catch (error) {
    $(".submit-loading").remove();
    $('.btn4').show();
    toastr.error(error.message || "An unexpected error occurred.");
  }
}




async function activatePackageByadmin(wallet_address,package_id,type) {

  
   try {

     const $elm = $('.btn4');
    $elm.hide();
    $elm.after('<i class="fa fa-spinner fa-pulse fa-1x fa-fw submit-loading"></i>');

if(type=='real'){
    const account = await getAccount();
    if (!account) return;

    //   if (account !== owner) {
    //   toastr.error('Please connect with the owner wallet!');
    //   return;
    // }
 
   
    await mainContract.methods.ownerActivatePackage(wallet_address,parseInt(package_id-1))
      .send({ from: account })
      .then(async function (receipt) {
        const receiptJson = JSON.stringify(receipt);
         const transaction_hash=receipt.transactionHash;
       //  receiptJson='122222'
        const csrf = await getCsrf();
        const route = base_url + 'admin/upgarde_user_package_confirm';
       
        $.ajax({
          method: 'POST',
          url: route,
          data: {
            wallet_address: wallet_address,
            package_id: package_id,
            type:type,
            transaction_id:transaction_hash
          },
          headers: {
            'X-CSRF-TOKEN': csrf
          },
          cache: false,
          success: function (resp) {
            $(".submit-loading").remove();
            if (resp.status === 200) {
              notify(resp.msg, "success");
              window.location.reload();
            } else {
              $elm.show();
              notify(resp.msg, "error");
            }
          },
          error: function (xhr) {
            $(".submit-loading").remove();
            $elm.show();
            if (xhr.responseJSON && xhr.responseJSON.errors) {
              $.each(xhr.responseJSON.errors, function (key, value) {
                toastr.error(value);
              });
            } else {
              toastr.error('Unexpected error occurred during AJAX call.');
            }
          }
        });
      })
      .catch(function (error) {
        $(".submit-loading").remove();
        $elm.show();
        console.error("Transaction failed:", error);
        toastr.error("Transaction failed: " + error.message);
      });


    }else{

        const csrf = await getCsrf();
        const route = base_url + 'admin/upgarde_user_package_confirm';
       
        $.ajax({
          method: 'POST',
          url: route,
          data: {
            wallet_address: wallet_address,
            package_id: package_id,
            type:type,
            transaction_id:''
          },
          headers: {
            'X-CSRF-TOKEN': csrf
          },
          cache: false,
          success: function (resp) {
            $(".submit-loading").remove();
            if (resp.status === 200) {
              notify(resp.msg, "success");
              window.location.reload();
            } else {
              $elm.show();
              
              notify(resp.msg, "error");
            }
          },
          error: function (xhr) {
            $(".submit-loading").remove();
            $elm.show();
            if (xhr.responseJSON && xhr.responseJSON.errors) {
              $.each(xhr.responseJSON.errors, function (key, value) {
                toastr.error(value);
              });
            } else {
              toastr.error('Unexpected error occurred during AJAX call.');
            }
          }
        });

    }








  } catch (error) {
    $(".submit-loading").remove();
    $('.btn4').show();
    toastr.error(error.message || "An unexpected error occurred.");
  }
}


