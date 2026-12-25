<?php 
//variadic functions
// The return true is outside the loop because we only want to return true after checking every error and finding none.
  function errorValidator(string ...$errors){
      foreach($errors as $error){
        if (!empty($error)) {
          return false;
        }
      }
      return true;
  }

?>